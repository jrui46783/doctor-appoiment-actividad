<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Muestra todos los tickets de soporte registrados.
     */
    public function index()
    {
        // Cargar todos los tickets junto con el usuario que los creó
        $tickets = Ticket::with('user')->latest()->get();

        return view('admin.tickets.index', compact('tickets'));
    }

    /**
     * Muestra el formulario para crear un nuevo ticket.
     */
    public function create()
    {
        return view('admin.tickets.create');
    }

    /**
     * Guarda el nuevo ticket en la base de datos.
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string|max:2000',
        ]);

        // Asignar el usuario autenticado como creador del ticket
        $data['user_id'] = Auth::id();
        $data['status']  = 'abierto';

        Ticket::create($data);

        return redirect()
            ->route('admin.tickets.index')
            ->with('swal', [
                'icon'  => 'success',
                'title' => 'Ticket enviado',
                'text'  => 'Tu ticket de soporte ha sido registrado exitosamente.',
            ]);
    }

    /**
     * Muestra el detalle de un ticket específico.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load('user');
        return view('admin.tickets.show', compact('ticket'));
    }

    /**
     * Actualiza el estado de un ticket (abierto, en progreso, cerrado).
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:abierto,en_progreso,cerrado',
        ]);

        $ticket->update(['status' => $request->status]);

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('swal', [
                'icon'  => 'success',
                'title' => 'Estado actualizado',
                'text'  => 'El estado del ticket ha sido actualizado.',
            ]);
    }

    /**
     * Elimina un ticket de soporte.
     */
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()
            ->route('admin.tickets.index')
            ->with('swal', [
                'icon'  => 'success',
                'title' => 'Ticket eliminado',
                'text'  => 'El ticket ha sido eliminado correctamente.',
            ]);
    }
}
