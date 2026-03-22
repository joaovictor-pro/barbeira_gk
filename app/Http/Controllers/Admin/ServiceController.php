<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function index()
    {
        $services = Service::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0.01',
            'duration_minutes' => 'required|integer|min:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Nome do serviço é obrigatório',
            'price.required' => 'Preço é obrigatório',
            'price.numeric' => 'Preço deve ser um número válido',
            'duration_minutes.required' => 'Duração é obrigatória',
            'image.image' => 'Arquivo deve ser uma imagem válida',
            'image.max' => 'Imagem não pode ter mais de 2MB',
        ]);

        $data = $validated;
        // Converter checkbox para booleano
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        // Salvar imagem se enviada
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('services', $imageName, 'public');
            $data['image'] = 'storage/services/' . $imageName;
        }

        Service::create($data);

        return redirect('/admin/servicos')->with('success', '✅ Serviço cadastrado com sucesso!');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0.01',
            'duration_minutes' => 'required|integer|min:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $validated;
        // Converter checkbox para booleano
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        // Salvar imagem se enviada
        if ($request->hasFile('image')) {
            // Deletar imagem antiga
            if ($service->image && file_exists(public_path($service->image))) {
                unlink(public_path($service->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('services', $imageName, 'public');
            $data['image'] = 'storage/services/' . $imageName;
        }

        $service->update($data);

        return redirect('/admin/servicos')->with('success', '✅ Serviço atualizado com sucesso!');
    }

    public function destroy(Service $service)
    {
        // Deletar imagem
        if ($service->image && file_exists(public_path($service->image))) {
            unlink(public_path($service->image));
        }

        $service->delete();

        return redirect('/admin/servicos')->with('success', '✅ Serviço deletado com sucesso!');
    }
}