<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GempaController extends Controller{
    public function gempaDirasakan(){
        $response = Http::get("https://data.bmkg.go.id/DataMKG/TEWS/gempadirasakan.json");
        if ($response->successful()) {
            $data = $response->json();
            return response()->json(["data" => $data['Infogempa']['gempa'], "status" => "success"]);
        }
    }
    public function gempaTerbaru(){
        $response = Http::get("https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json");
        if ($response->successful()) {
            $data = $response->json();
            return response()->json(["data" => $data['Infogempa']['gempa'], "status" => "success"]);
        }
    }
    public function gempaLimaplusMag(){
        $response = Http::get("https://data.bmkg.go.id/DataMKG/TEWS/gempaterkini.json");
        if ($response->successful()) {
            $data = $response->json();
            return response()->json(["data" => $data['Infogempa']['gempa'], "status" => "success"]);
        }
    }
}