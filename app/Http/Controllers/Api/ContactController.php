<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $query = Contact::filter($request->all());

        if ($request->has('stats')) {
            return response()->json([
                'success' => true,
                'data' => Contact::getStats()->first()
            ]);
        }

        $contacts = $query->orderBy('created_at', 'DESC')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => [
                'contacts' => ContactResource::collection($contacts)->resolve(),
                'stats' => $request->has('include_stats') ? Contact::getStats()->first() : null,
                'pagination' => [
                    'current_page' => $contacts->currentPage(),
                    'last_page' => $contacts->lastPage(),
                    'per_page' => $contacts->perPage(),
                    'total' => $contacts->total(),
                ]
            ]
        ]);
    }

    public function store(StoreContactRequest $request)
    {
        $contact = Contact::create($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Contacto enviado correctamente',
            'data' => new ContactResource($contact)
        ], 201);
    }

    public function show(Contact $contact)
    {
        return response()->json([
            'success' => true,
            'data' => new ContactResource($contact)
        ]);
    }

    public function update(Request $request, Contact $contact)
    {
        $contact->update($request->only('status'));
        return response()->json([
            'success' => true,
            'message' => 'Estado actualizado',
            'data' => new ContactResource($contact)
        ]);
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return response()->json([
            'success' => true,
            'message' => 'Contacto eliminado'
        ]);
    }

    public function export()
    {
        $contacts = Contact::all();
        $filename = "contactos_" . date('Y-m-d') . ".csv";

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate",
            "Expires"             => "0"
        ];

        $callback = function() use($contacts) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Nombre', 'Email', 'Teléfono', 'Empresa', 'Servicio', 'Mensaje', 'Estado', 'Fecha']);

            foreach ($contacts as $contact) {
                fputcsv($file, [
                    $contact->id, $contact->name, $contact->email, $contact->phone,
                    $contact->company, $contact->service, $contact->message,
                    $contact->status, $contact->created_at,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
