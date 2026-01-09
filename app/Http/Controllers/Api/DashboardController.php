<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Contact;
use App\Models\Personnel;
use App\Models\Project;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\ContactResource;

class DashboardController extends Controller
{
    /**
     * Get a global summary of the system using optimized query scopes
     */
    public function getSummary()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'projects' => Project::getStats()->first(),
                    'contacts' => Contact::getStats()->first(),
                ],
                'counts' => [
                    'clients' => Client::count(),
                    'personnel' => Personnel::count(),
                    'projects' => Project::count(),
                    'contacts' => Contact::count(),
                ],
                'latest' => [
                    'projects' => ProjectResource::collection(
                        Project::with('client')->orderBy('created_at', 'DESC')->limit(5)->get()
                    )->resolve(),
                    'contacts' => ContactResource::collection(
                        Contact::orderBy('created_at', 'DESC')->limit(5)->get()
                    )->resolve(),
                ]
            ]
        ]);
    }
}
