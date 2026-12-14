<?php

namespace App\Http\Controllers\Esaku\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;
use GuzzleHttp\Exception\BadResponseException;

class MonitoringPosController extends Controller
{
    public function __contruct()
    {
        if (!Session::get('login')) {
            return redirect('esaku-auth/login')->with('alert', 'Session telah habis !');
        }
    }

    public function index(Request $request)
    {
        return $this->forward('GET', 'esaku-dash/monitoring-pos', [
            'query' => $request->query(),
        ]);
    }

    public function drill(Request $request)
    {
        return $this->forward('GET', 'esaku-dash/monitoring-pos-drill', [
            'query' => $request->query(),
        ]);
    }

    public function showQris(Request $request)
    {
        return $this->forward('GET', 'esaku-dash/monitoring-pos-qris', [
            'query' => $request->query(),
        ]);
    }

    public function saveQris(Request $request)
    {
        return $this->forward('POST', 'esaku-dash/monitoring-pos-qris', [
            'json' => [
                'no_jual' => $request->input('no_jual'),
                'status_foto' => $request->input('status_foto'),
                'catatan' => $request->input('catatan'),
                'foto_nama' => $request->input('foto_nama'),
                'foto_data' => $request->input('foto_data'),
            ],
        ]);
    }

    private function forward($method, $path, $options)
    {
        try {
            $client = new Client(['timeout' => 120]);
            $options['headers'] = [
                'Authorization' => 'Bearer ' . Session::get('token'),
                'Accept' => 'application/json',
            ];
            $response = $client->request($method, config('api.url') . $path, $options);
            return response($response->getBody()->getContents(), $response->getStatusCode())
                ->header('Content-Type', 'application/json');
        } catch (BadResponseException $ex) {
            $response = $ex->getResponse();
            $body = $response ? $response->getBody()->getContents() : '';
            $res = json_decode($body, true);
            return response()->json([
                'message' => is_array($res) && isset($res['message']) ? $res['message'] : 'Gagal menghubungi API monitoring',
                'status' => false,
            ], 200);
        }
    }
}
