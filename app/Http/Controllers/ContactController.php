<?php

namespace App\Http\Controllers;

use App\Jobs\ImportContactsJob;
use App\Services\ContactService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    public function __construct(protected ContactService $service)
    {
    }

    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);

        $contacts = $this->service->getAll($perPage);

        return view('contacts.index', compact('contacts'));
    }
    // public function store(Request $request)
    // {
    //     $this->service->create($request->all());
    //     return redirect()->route('contacts.index');
    // }

    // public function update(Request $request, $id)
    // {
    //     $this->service->update($id, $request->all());
    //     return redirect()->route('contacts.index');
    // }

    // public function destroy($id)
    // {
    //     $this->service->delete($id);
    //     return redirect()->route('contacts.index');
    // }

    public function uploadForm()
    {
        return view('contacts.upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $path = $request->file('file')->store('imports');

        logger('Stored Path: ' . $path);
        logger('Exists after upload: ' . (Storage::exists($path) ? 'YES' : 'NO'));
        logger('Full Path: ' . Storage::path($path));

        ImportContactsJob::dispatch($path);

        return redirect()->back()->with('success', 'Import started!');
    }
}
