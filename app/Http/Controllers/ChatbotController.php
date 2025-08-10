<?php

namespace App\Http\Controllers;

use App\Models\Message;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ChatbotController extends Controller
{
    public function showChat(Request $request)
    {
        $sessionId = $request->session()->get('chatbot_session_id');
        if (!$sessionId) {
            $sessionId = Str::uuid()->toString();
            $request->session()->put('chatbot_session_id', $sessionId);
        }
        $messages = Message::where('session_id', $sessionId)->orderBy('created_at')->get();
        return view('chatbot', ['messages' => $messages, 'sessionId' => $sessionId]);
    }

    /**
     * PERUBAHAN: Metode baru untuk membersihkan riwayat chat.
     */
    public function clearChat(Request $request)
    {
        $sessionId = $request->session()->get('chatbot_session_id');

        if ($sessionId) {
            Message::where('session_id', $sessionId)->delete();
            return response()->json(['success' => true, 'message' => 'Riwayat percakapan dibersihkan.']);
        }

        return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan.'], 400);
    }

    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:2048',
            'file' => 'nullable|string',
            'mimeType' => 'nullable|string|required_with:file',
        ]);

        if ($validator->fails()) {
            return response()->json(['reply' => ['type' => 'text', 'content' => 'Permintaan tidak valid.']], 400);
        }

        $validated = $validator->validated();
        $userMessage = $validated['message'];
        $sessionId = $request->session()->get('chatbot_session_id');

        if (!$sessionId) return response()->json(['error' => 'Sesi tidak valid'], 419);

        $dbMessage = $userMessage . (isset($validated['file']) ? ' (File terlampir)' : '');
        Message::create(['session_id' => $sessionId, 'sender' => 'user', 'message' => $dbMessage]);
        
        $imageKeywords = ['gambar', 'buatkan gambar', 'generate image', 'lukiskan', 'ciptakan gambar'];
        $isImageRequest = Str::contains(strtolower($userMessage), $imageKeywords) && !isset($validated['file']);

        try {
            if ($isImageRequest) {
                $imageData = $this->askImagen($userMessage);
                $botMessageContent = $imageData;
                $messageType = 'image';
                $dbBotMessage = 'image::' . $imageData;
            } else {
                $parts = [['text' => $userMessage]];
                if (isset($validated['file'])) {
                    $mimeType = $validated['mimeType'];
                    $base64File = $validated['file'];
                    $supportedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/heic', 'image/heif', 'application/pdf', 'text/plain'];
                    if (!in_array($mimeType, $supportedMimeTypes)) {
                         return response()->json(['reply' => ['type' => 'text', 'content' => "Maaf, jenis file '{$mimeType}' tidak didukung."]], 415);
                    }
                    $fileData = base64_decode(preg_replace('#^data:.*?;base64,#i', '', $base64File));
                    $parts[] = [
                        'inline_data' => ['mime_type' => $mimeType, 'data' => base64_encode($fileData)]
                    ];
                }
                $contents = [['role' => 'user', 'parts' => $parts]];
                $botMessageContent = $this->askGemini($contents);
                $messageType = 'text';
                $dbBotMessage = $botMessageContent;
            }

            Message::create(['session_id' => $sessionId, 'sender' => 'bot', 'message' => $dbBotMessage]);
            return response()->json(['reply' => ['type' => $messageType, 'content' => $botMessageContent]]);

        } catch (RequestException $e) {
            $responseBody = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : 'No response body.';
            Log::error("Guzzle RequestException saat memproses permintaan: " . $e->getMessage(), ['response_body' => $responseBody]);
            return response()->json(['reply' => ['type' => 'text', 'content' => 'Maaf, terjadi masalah saat menghubungi layanan AI. Silakan periksa log.']], 500);
        } catch (\Exception $e) {
            Log::error("Exception umum saat memproses permintaan: " . $e->getMessage());
            return response()->json(['reply' => ['type' => 'text', 'content' => 'Maaf, terjadi masalah di pihak saya.']], 500);
        }
    }

    private function askImagen(string $prompt): string
    {
        $client = new Client(['timeout' => 120]);
        $url = "https://generativelanguage.googleapis.com/v1beta/models/imagen-3.0-generate-002:predict?key=" . env('GEMINI_API_KEY');
        
        $payload = [
            'instances' => [['prompt' => $prompt]],
            'parameters' => ['sampleCount' => 1]
        ];

        $response = $client->post($url, ['json' => $payload]);
        $body = json_decode($response->getBody()->getContents(), true);

        if (empty($body['predictions'][0]['bytesBase64Encoded'])) {
            throw new \Exception('Gagal menghasilkan gambar dari Imagen. Respons tidak berisi data gambar.');
        }

        return $body['predictions'][0]['bytesBase64Encoded'];
    }

    private function askGemini(array $contents): string
    {
        $client = new Client(['timeout' => 90]);
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent?key=" . env('GEMINI_API_KEY');
        
        $response = $client->post($url, ['json' => ['contents' => $contents]]);
        $body = json_decode($response->getBody()->getContents(), true);

        if (empty($body['candidates'][0]['content']['parts'][0]['text'])) {
            return 'Saya telah memproses informasi Anda. Apa yang ingin Anda ketahui?';
        }
        return $body['candidates'][0]['content']['parts'][0]['text'];
    }
}
