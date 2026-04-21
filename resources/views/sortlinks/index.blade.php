<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sort Link Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <!-- Header with Logout Button -->
            <div class="mb-12 flex items-start justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900">Sort Link Manager</h1>
                    <p class="mt-2 text-gray-600">Buat dan kelola URL pendek Anda</p>
                </div>
                <a href="{{ route('auth.logout') }}"
                    class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                    Logout
                </a>
            </div>

            <!-- Form Section -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-2xl font-semibold text-gray-900 mb-6">Buat Sort Link Baru</h2>

                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('sortlinks.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="original_url" class="block text-sm font-medium text-gray-700 mb-2">
                            URL Original
                        </label>
                        <input type="url" id="original_url" name="original_url"
                            placeholder="https://example.com/very/long/url" value="{{ old('original_url') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                            required>
                    </div>

                    <div>
                        <label for="short_code" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Short Link
                        </label>
                        <input type="text" id="short_code" name="short_code" placeholder="contoh-link"
                            value="{{ old('short_code') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                            required>
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                        Buat Sort Link
                    </button>
                </form>
            </div>

            <!-- List Section -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-semibold text-gray-900 mb-6">Daftar Sort Link</h2>

                @if ($sortLinks->count() > 0)
                    <div class="space-y-4">
                        @foreach ($sortLinks as $link)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-600 mb-1">Short Code</p>
                                        <p class="text-lg font-semibold text-blue-600 break-all">{{ $link->short_code }}
                                        </p>

                                        <p class="text-sm font-medium text-gray-600 mt-3 mb-1">URL Original</p>
                                        <p class="text-sm text-gray-700 break-all hover:text-blue-600 cursor-pointer">
                                            <a href="{{ $link->original_url }}" target="_blank"
                                                rel="noopener noreferrer">
                                                {{ $link->original_url }}
                                            </a>
                                        </p>

                                        <p class="text-xs text-gray-500 mt-3">
                                            Dibuat: {{ $link->created_at->format('d/m/Y H:i') }}
                                        </p>
                                    </div>

                                    <div class="flex gap-2">
                                        <button
                                            onclick="copyToClipboard('{{ url('/') }}/{{ $link->short_code }}')"
                                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-lg transition duration-200">
                                            Salin
                                        </button>
                                        <button
                                            onclick="openEditModal('{{ $link->id }}', '{{ $link->original_url }}', '{{ $link->short_code }}')"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                                            Edit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg">Belum ada sort link. Buat yang pertama di atas!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md mx-4">
            <h3 class="text-2xl font-semibold text-gray-900 mb-6">Edit Sort Link</h3>

            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_original_url" class="block text-sm font-medium text-gray-700 mb-2">
                        URL Original
                    </label>
                    <input type="url" id="edit_original_url" name="original_url"
                        placeholder="https://example.com/very/long/url"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        required>
                </div>

                <div>
                    <label for="edit_short_code" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Short Link
                    </label>
                    <input type="text" id="edit_short_code" name="short_code" placeholder="contoh-link"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                        required>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                        Simpan Perubahan
                    </button>
                    <button type="button" onclick="closeEditModal()"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition duration-200">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function copyToClipboard(text) {
            // Try modern Clipboard API first
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Short code "' + text + '" berhasil disalin!',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }).catch(err => {
                    // Fallback jika gagal
                    copyToClipboardFallback(text);
                });
            } else {
                // Fallback untuk browser lama
                copyToClipboardFallback(text);
            }
        }

        function copyToClipboardFallback(text) {
            // Membuat textarea temporary
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';

            document.body.appendChild(textarea);
            textarea.select();

            try {
                document.execCommand('copy');
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Short code "' + text + '" berhasil disalin!',
                    timer: 2000,
                    showConfirmButton: false
                });
            } catch (err) {
                console.error('Gagal menyalin:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Gagal menyalin, silakan coba manual'
                });
            }

            document.body.removeChild(textarea);
        }

        function openEditModal(id, originalUrl, shortCode) {
            document.getElementById('edit_original_url').value = originalUrl;
            document.getElementById('edit_short_code').value = shortCode;
            document.getElementById('editForm').action = `/sortlinks/${id}`;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });
    </script>
</body>

</html>
