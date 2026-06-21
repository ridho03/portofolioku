<section class="mt-8 rounded-2xl border border-white/10 bg-white/[0.03] p-5 sm:p-6">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-cyan-300">Galeri Proyek</p>
            <h2 class="mt-2 text-xl font-bold text-white">Kelola gambar galeri</h2>
            <p class="mt-2 text-sm leading-6 text-zinc-400">
                Atur caption, teks alternatif, urutan, dan gambar sampul. Simpan setiap gambar secara terpisah.
            </p>
        </div>
        <span class="text-sm text-zinc-500">{{ $project->images->count() }} gambar</span>
    </div>

    @if ($project->images->isEmpty())
        <div class="mt-6 rounded-xl border border-dashed border-white/10 px-5 py-10 text-center text-sm text-zinc-500">
            Belum ada gambar galeri. Tambahkan gambar melalui formulir proyek di atas.
        </div>
    @else
        <div class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($project->images as $image)
                <article class="overflow-hidden rounded-2xl border border-white/10 bg-zinc-950/70">
                    <div class="relative aspect-video overflow-hidden bg-zinc-900">
                        <img
                            src="{{ asset('storage/'.$image->image_path) }}"
                            alt="{{ $image->alt_text ?: $project->title }}"
                            class="h-full w-full object-cover"
                            loading="lazy"
                        >
                        @if ($image->is_cover)
                            <span class="absolute left-3 top-3 rounded-full bg-cyan-400 px-3 py-1 text-xs font-bold text-zinc-950">
                                Sampul
                            </span>
                        @endif
                    </div>

                    <form
                        action="{{ route('admin.project-images.update', $image) }}"
                        method="POST"
                        class="grid gap-4 p-4"
                        data-loading-form
                    >
                        @csrf
                        @method('PUT')

                        <label class="admin-field">
                            <span class="admin-field-label">Caption</span>
                            <input
                                type="text"
                                name="caption"
                                value="{{ old('caption', $image->caption) }}"
                                maxlength="255"
                                class="admin-field-control"
                            >
                        </label>

                        <label class="admin-field">
                            <span class="admin-field-label">Teks alternatif</span>
                            <input
                                type="text"
                                name="alt_text"
                                value="{{ old('alt_text', $image->alt_text) }}"
                                maxlength="255"
                                class="admin-field-control"
                            >
                        </label>

                        <div class="grid grid-cols-[1fr_auto] items-end gap-3">
                            <label class="admin-field">
                                <span class="admin-field-label">Urutan</span>
                                <input
                                    type="number"
                                    name="sort_order"
                                    value="{{ old('sort_order', $image->sort_order ?? 0) }}"
                                    min="0"
                                    max="9999"
                                    class="admin-field-control"
                                >
                            </label>

                            <label class="mb-1 flex min-h-11 items-center gap-2 rounded-xl border border-white/10 px-3 text-sm text-zinc-300">
                                <input type="checkbox" name="is_cover" value="1" @checked($image->is_cover)>
                                Sampul
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="admin-button admin-button-secondary w-full"
                            data-submit-button
                            data-loading-text="Menyimpan..."
                        >
                            <span data-button-label>Simpan Informasi</span>
                            <span class="button-spinner hidden" data-button-spinner aria-hidden="true"></span>
                        </button>
                    </form>

                    <form
                        action="{{ route('admin.project-images.destroy', $image) }}"
                        method="POST"
                        class="border-t border-white/10 p-4"
                        data-confirm-form
                        data-confirm-message="Hapus gambar galeri ini secara permanen?"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full rounded-xl border border-red-400/20 px-4 py-2.5 text-sm font-semibold text-red-300 transition hover:border-red-400/50 hover:bg-red-400/10">
                            Hapus Gambar
                        </button>
                    </form>
                </article>
            @endforeach
        </div>
    @endif
</section>
