<?php

namespace App\Http\Controllers;
use App\Models\Template;
use Illuminate\Http\Request;
use App\Services\TemplateService;

class TemplateController extends Controller
{
    public function __construct(protected TemplateService $templateService)
    {
    }
    public function index()
    {
        $templates = $this->templateService->all();
        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $this->templateService->createTemplate($data);
        return redirect()->route('templates.index');
    }

    public function edit($id)
    {
        $template = $this->templateService->find($id);
        return view('templates.update', compact('template'));
    }

    public function update(Request $request, $id)
    {
        $this->templateService->update($id, $request->all());
        return redirect()->route('templates.index');
    }
}