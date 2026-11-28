@extends('layouts.app')

@section('content')
<div class="space-y-4 max-w-5xl mx-auto" x-data="{ createModal: false, editModal: false, editCategory: {} }">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white p-3.5 rounded-lg border border-slate-200 shadow-xs">
        <div>
            <h1 class="text-sm font-bold text-slate-800">3. Furniture Product Categories</h1>
            <p class="text-xs text-slate-500">Organize sofas, beds, dining sets, wardrobes, chairs, and custom furniture</p>
        </div>
        <button type="button" @click="createModal = true" 
                class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-3 py-1.5 rounded text-xs shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Category</span>
        </button>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 font-semibold text-slate-600">
                        <th class="py-2.5 px-3">#</th>
                        <th class="py-2.5 px-3">Category Name</th>
                        <th class="py-2.5 px-3">Slug</th>
                        <th class="py-2.5 px-3">Description</th>
                        <th class="py-2.5 px-3 text-center">Products Count</th>
                        <th class="py-2.5 px-3 text-center">Status</th>
                        <th class="py-2.5 px-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $index => $cat)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-2.5 px-3 text-slate-400 font-mono">{{ $index + 1 }}</td>
                            <td class="py-2.5 px-3 font-bold text-slate-900">
                                {{ $cat->name }}
                            </td>
                            <td class="py-2.5 px-3 font-mono text-slate-500 text-[11px]">{{ $cat->slug }}</td>
                            <td class="py-2.5 px-3 text-slate-600 max-w-xs truncate">{{ $cat->description ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-center">
                                <a href="{{ route('products.index', ['category_id' => $cat->id]) }}" 
                                   class="px-2 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold font-mono">
                                    {{ $cat->products_count }} items
                                </a>
                            </td>
                            <td class="py-2.5 px-3 text-center">
                                @if($cat->is_active)
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Active</span>
                                @else
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500">Disabled</span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 text-right space-x-1">
                                <button type="button" 
                                        @click="editCategory = { id: {{ $cat->id }}, name: '{{ addslashes($cat->name) }}', description: '{{ addslashes($cat->description) }}', is_active: {{ $cat->is_active ? 'true' : 'false' }} }; editModal = true"
                                        class="p-1.5 text-slate-500 hover:text-amber-600 rounded hover:bg-slate-100">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </button>
                                <form method="POST" action="{{ route('categories.destroy', $cat->id) }}" class="inline" onsubmit="return confirm('Delete category {{ addslashes($cat->name) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded hover:bg-rose-50" title="Delete">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Category Modal -->
    <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="createModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Add New Category</h3>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Category Name *</label>
                    <input type="text" name="name" required class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="e.g. Recliner Sofas">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none" placeholder="Brief description"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="create_active" value="1" checked class="rounded border-slate-300 text-amber-600">
                    <label for="create_active" class="text-xs text-slate-700">Active (Visible in POS & Catalog)</label>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="createModal = false" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs">Save Category</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
        <div @click.away="editModal = false" class="bg-white rounded-lg max-w-md w-full p-5 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h3 class="text-sm font-bold text-slate-900">Edit Category</h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form :action="'{{ url('categories') }}/' + editCategory.id" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Category Name *</label>
                    <input type="text" name="name" x-model="editCategory.name" required class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Description</label>
                    <textarea name="description" x-model="editCategory.description" rows="2" class="w-full px-3 py-1.5 border border-slate-300 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="edit_active" value="1" x-model="editCategory.is_active" class="rounded border-slate-300 text-amber-600">
                    <label for="edit_active" class="text-xs text-slate-700">Active (Visible in POS & Catalog)</label>
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-3 py-1.5 border border-slate-300 rounded text-xs font-medium text-slate-700 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold rounded text-xs">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
