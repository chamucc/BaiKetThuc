<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlideController extends Controller
{
    public function index()
    {
        $slides = Slide::orderBy('order')->get();
        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.slides.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'order' => 'nullable|integer|min:0',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề.',
            'image.required' => 'Vui lòng chọn hình ảnh.',
            'image.image'    => 'File phải là hình ảnh.',
            'image.max'      => 'Ảnh tối đa 4MB.',
        ]);

        $data = $request->only('title', 'subtitle', 'link');
        $data['order']     = $request->input('order', 0);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['image']     = $request->file('image')->store('slides', 'public');

        Slide::create($data);
        return redirect()->route('admin.slides.index')->with('success', 'Tạo slide thành công!');
    }

    public function edit(Slide $slide)
    {
        return view('admin.slides.edit', compact('slide'));
    }

    public function update(Request $request, Slide $slide)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'order' => 'nullable|integer|min:0',
        ]);

        $data = $request->only('title', 'subtitle', 'link');
        $data['order']     = $request->input('order', 0);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($slide->image) {
                Storage::disk('public')->delete($slide->image);
            }
            $data['image'] = $request->file('image')->store('slides', 'public');
        }

        $slide->update($data);
        return redirect()->route('admin.slides.index')->with('success', 'Cập nhật slide thành công!');
    }

    public function destroy(Slide $slide)
    {
        if ($slide->image) {
            Storage::disk('public')->delete($slide->image);
        }
        $slide->delete();
        return redirect()->route('admin.slides.index')->with('success', 'Đã xóa slide!');
    }

    public function toggleActive(Slide $slide)
    {
        $slide->update(['is_active' => !$slide->is_active]);
        return redirect()->route('admin.slides.index')
            ->with('success', 'Đã ' . ($slide->is_active ? 'ẩn' : 'hiện') . ' slide!');
    }
}
