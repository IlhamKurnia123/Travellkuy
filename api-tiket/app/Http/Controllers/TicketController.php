<?php
namespace App\Http\Controllers;

use App\Models\KeretaTicket;
use App\Models\PesawatTicket;
use Illuminate\Http\Request;

class TicketController extends Controller {
    // CRUD KERETA [cite: 158-162]
    public function indexKereta() { return response()->json(KeretaTicket::all()); }
    public function storeKereta(Request $request) {
        return response()->json(KeretaTicket::create($request->all()), 201);
    }
    public function updateKereta(Request $request, $id) {
        $ticket = KeretaTicket::findOrFail($id);
        $ticket->update($request->all());
        return response()->json($ticket);
    }
    public function destroyKereta($id) {
        KeretaTicket::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }

    // CRUD PESAWAT [cite: 158-162]
    public function indexPesawat() { return response()->json(PesawatTicket::all()); }
    public function storePesawat(Request $request) {
        return response()->json(PesawatTicket::create($request->all()), 201);
    }
    public function updatePesawat(Request $request, $id) {
        $ticket = PesawatTicket::findOrFail($id);
        $ticket->update($request->all());
        return response()->json($ticket);
    }
    public function destroyPesawat($id) {
        PesawatTicket::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}