<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    private function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'min_price' => 'required|numeric|min:0|max:999999',
            'max_price' => 'required|numeric|gte:min_price|max:999999',
        ];
    }

    private function messages(): array
    {
        return [
            'category_id.required' => 'Please choose a category.',
            'name.required' => 'Please enter the service name.',
            'min_price.required' => 'Please enter the minimum price.',
            'min_price.numeric' => 'The minimum price must be a number.',
            'max_price.required' => 'Please enter the maximum price.',
            'max_price.numeric' => 'The maximum price must be a number.',
            'max_price.gte' => 'The maximum price must be equal to or higher than the minimum price.',
        ];
    }

    public function index()
    {
        $services = Service::with('category')->orderBy('name')->get();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['is_active'] = $request->boolean('is_active');

        Service::create($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['is_active'] = $request->boolean('is_active');

        $service->update($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted.');
    }
}
