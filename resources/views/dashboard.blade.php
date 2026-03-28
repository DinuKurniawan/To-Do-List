<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="ui-kicker">Productivity Hub</p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-slate-100">
                    To Do List Plus
                </h2>
            </div>
            <p class="text-sm text-gray-500 dark:text-slate-300">Kelola tugas pribadi Anda dengan aman.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 ui-card-soft px-4 py-3 text-sm text-emerald-700 dark:text-emerald-200">
                    Aksi berhasil: {{ session('status') }}
                </div>
            @endif

            @if ($errors->has('reorder'))
                <div class="mb-4 ui-card-soft px-4 py-3 text-sm text-red-700 dark:text-rose-200">
                    {{ $errors->first('reorder') }}
                </div>
            @endif

            <div class="grid gap-4 md:grid-cols-3">
                <div class="ui-card p-5">
                    <p class="text-sm text-slate-500">Total Tugas</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $totalTasks }}</p>
                </div>
                <div class="ui-card p-5">
                    <p class="text-sm text-slate-500">Belum Selesai</p>
                    <p class="mt-2 text-2xl font-semibold text-amber-600">{{ $pendingTasks }}</p>
                </div>
                <div class="ui-card p-5">
                    <p class="text-sm text-slate-500">Selesai</p>
                    <p class="mt-2 text-2xl font-semibold text-emerald-600">{{ $completedTasks }}</p>
                </div>
            </div>

            <div class="mt-4 ui-card p-5">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-600">Progress Penyelesaian</span>
                    <span class="font-semibold text-slate-800">{{ $progress }}%</span>
                </div>
                <div class="mt-2 h-3 w-full rounded-full bg-slate-200">
                    <div class="h-3 rounded-full bg-gradient-to-r from-indigo-600 to-violet-600 transition-all duration-300" style="width: {{ $progress }}%"></div>
                </div>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-3">
                <div class="space-y-6 lg:col-span-1">
                    <div class="ui-card p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="ui-section-title">Tambah Kategori</h3>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Custom List</span>
                        </div>
                        <form method="POST" action="{{ route('categories.store') }}" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="new-category" value="Nama Kategori" />
                                <x-text-input id="new-category" name="name" class="mt-1 block w-full" required />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>
                            <x-primary-button>Simpan Kategori</x-primary-button>
                        </form>
                    </div>

                    <div class="ui-card p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="ui-section-title">Tambah Tugas</h3>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Quick Create</span>
                        </div>
                        <form method="POST" action="{{ route('tasks.store') }}" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <x-input-label for="title" value="Judul Tugas" />
                                <x-text-input id="title" name="title" class="mt-1 block w-full" required />
                                <x-input-error class="mt-2" :messages="$errors->get('title')" />
                            </div>

                            <div>
                                <x-input-label for="description" value="Deskripsi" />
                                <textarea id="description" name="description" rows="3" class="ui-input mt-1 block w-full"></textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('description')" />
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="priority" value="Prioritas" />
                                    <select id="priority" name="priority" class="ui-input mt-1 block w-full">
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                    </select>
                                </div>
                                <div>
                                    <x-input-label for="due_date" value="Deadline" />
                                    <x-text-input id="due_date" type="date" name="due_date" class="mt-1 block w-full" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="category_id" value="Kategori" />
                                <select id="category_id" name="category_id" class="ui-input mt-1 block w-full">
                                    <option value="">Tanpa Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <x-primary-button>Simpan Tugas</x-primary-button>
                        </form>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-2">
                    <div class="ui-card p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="ui-section-title">Filter & Pencarian</h3>
                            <span class="text-xs text-slate-500 dark:text-slate-400">Multi Filter</span>
                        </div>
                        <form method="GET" action="{{ route('dashboard') }}" class="mt-4 grid grid-cols-1 gap-3 md:grid-cols-6">
                            <input
                                type="text"
                                name="search"
                                value="{{ $filters['search'] }}"
                                placeholder="Cari judul tugas..."
                                class="ui-input"
                            />
                            <select name="status" class="ui-input">
                                <option value="">Semua Status</option>
                                <option value="pending" @selected($filters['status'] === 'pending')>Pending</option>
                                <option value="completed" @selected($filters['status'] === 'completed')>Completed</option>
                            </select>
                            <select name="priority" class="ui-input">
                                <option value="">Semua Prioritas</option>
                                <option value="low" @selected($filters['priority'] === 'low')>Low</option>
                                <option value="medium" @selected($filters['priority'] === 'medium')>Medium</option>
                                <option value="high" @selected($filters['priority'] === 'high')>High</option>
                            </select>
                            <select name="category_id" class="ui-input">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected($filters['category_id'] === (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <select name="sort" class="ui-input">
                                <option value="custom" @selected($filters['sort'] === 'custom')>Urutan Manual</option>
                                <option value="due_asc" @selected($filters['sort'] === 'due_asc')>Deadline Terdekat</option>
                                <option value="priority_desc" @selected($filters['sort'] === 'priority_desc')>Prioritas Tertinggi</option>
                            </select>
                            <div class="md:col-span-6">
                                <x-primary-button>Terapkan Filter</x-primary-button>
                            </div>
                        </form>
                    </div>

                    <div class="ui-card p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="ui-section-title">Daftar Tugas</h3>
                            <span class="text-xs text-slate-500 dark:text-slate-400">{{ $tasks->total() }} item</span>
                        </div>
                        @if ($tasks->isEmpty())
                            <p class="mt-4 text-sm text-slate-500">Belum ada tugas sesuai filter.</p>
                        @else
                            <div class="mt-4 space-y-4">
                                @foreach ($tasks as $task)
                                    <div class="ui-card-soft p-4">
                                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                            <div>
                                                <p class="font-semibold text-slate-900">{{ $task->title }}</p>
                                                @if ($task->description)
                                                    <p class="mt-1 text-sm text-slate-600">{{ $task->description }}</p>
                                                @endif

                                                <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                                                    @php
                                                        $priorityColor = match ($task->priority) {
                                                            'high' => 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-200',
                                                            'medium' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-200',
                                                            default => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-200',
                                                        };
                                                    @endphp
                                                    <span class="rounded-full px-2 py-1 {{ $priorityColor }}">
                                                        {{ strtoupper($task->priority) }}
                                                    </span>
                                                    <span class="rounded-full px-2 py-1 bg-slate-100 text-slate-700 dark:bg-slate-700/70 dark:text-slate-100">
                                                        {{ ucfirst($task->status) }}
                                                    </span>
                                                    @if ($task->category)
                                                        <span class="rounded-full px-2 py-1 bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-200">
                                                            {{ $task->category->name }}
                                                        </span>
                                                    @endif
                                                    @if ($task->due_date)
                                                        <span class="rounded-full px-2 py-1 bg-slate-100 text-slate-700 dark:bg-slate-700/70 dark:text-slate-100">
                                                            Due {{ $task->due_date->format('d M Y') }}
                                                        </span>
                                                    @endif
                                                    @if ($task->status === 'pending' && $task->due_date && $task->due_date->isPast())
                                                        <span class="rounded-full px-2 py-1 bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-200">Terlambat</span>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex flex-wrap gap-2">
                                                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="ui-btn rounded-lg bg-gradient-to-r from-indigo-600 to-violet-600 px-3 py-1.5 text-white hover:from-indigo-500 hover:to-violet-500">
                                                        Toggle Status
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="ui-btn rounded-lg bg-gradient-to-r from-rose-600 to-red-600 px-3 py-1.5 text-white hover:from-rose-500 hover:to-red-500">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="mt-4 border-t border-slate-200/80 pt-4 dark:border-slate-700/70">
                                            <details>
                                                <summary class="cursor-pointer text-sm font-medium text-slate-700">Edit / Urutkan Tugas</summary>
                                                <div class="mt-3 grid gap-3 lg:grid-cols-2">
                                                    <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input name="title" value="{{ $task->title }}" class="ui-input w-full text-sm" required />
                                                        <textarea name="description" rows="2" class="ui-input w-full text-sm">{{ $task->description }}</textarea>
                                                        <div class="grid grid-cols-2 gap-2">
                                                            <select name="priority" class="ui-input text-sm">
                                                                @foreach (['low', 'medium', 'high'] as $value)
                                                                    <option value="{{ $value }}" @selected($task->priority === $value)>{{ ucfirst($value) }}</option>
                                                                @endforeach
                                                            </select>
                                                            <input type="date" name="due_date" value="{{ optional($task->due_date)->format('Y-m-d') }}" class="ui-input text-sm" />
                                                        </div>
                                                        <select name="category_id" class="ui-input w-full text-sm">
                                                            <option value="">Tanpa Kategori</option>
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->id }}" @selected($task->category_id === $category->id)>{{ $category->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <button class="ui-btn rounded-lg bg-slate-700 px-3 py-1.5 text-white hover:bg-slate-600">
                                                            Simpan Perubahan
                                                        </button>
                                                    </form>

                                                    <form method="POST" action="{{ route('tasks.reorder', $task) }}" class="space-y-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <label class="text-sm text-slate-700">Posisi urutan (1-{{ $tasks->total() }})</label>
                                                        <input
                                                            type="number"
                                                            name="position"
                                                            min="1"
                                                            max="{{ $tasks->total() }}"
                                                            value="{{ $loop->iteration }}"
                                                            class="ui-input w-full text-sm"
                                                        />
                                                        <button class="ui-btn rounded-lg bg-amber-600 px-3 py-1.5 text-white hover:bg-amber-500">
                                                            Ubah Urutan
                                                        </button>
                                                    </form>
                                                </div>
                                            </details>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4">
                                {{ $tasks->links() }}
                            </div>
                        @endif
                    </div>

                    <div class="ui-card p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="ui-section-title">Trash (Soft Deletes)</h3>
                            <span class="text-xs text-slate-500 dark:text-slate-400">{{ $trashedTasks->count() }} terbaru</span>
                        </div>
                        @if ($trashedTasks->isEmpty())
                            <p class="mt-4 text-sm text-slate-500">Trash kosong.</p>
                        @else
                            <div class="mt-4 space-y-3">
                                @foreach ($trashedTasks as $trashedTask)
                                    <div class="ui-card-soft flex flex-col gap-2 p-3 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <p class="font-medium text-slate-800">{{ $trashedTask->title }}</p>
                                            <p class="text-xs text-slate-500">Dihapus pada {{ optional($trashedTask->deleted_at)->format('d M Y H:i') }}</p>
                                        </div>
                                        <div class="flex gap-2">
                                            <form method="POST" action="{{ route('tasks.restore', $trashedTask->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="ui-btn rounded-lg bg-emerald-600 px-3 py-1.5 text-white hover:bg-emerald-500">
                                                    Restore
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('tasks.forceDelete', $trashedTask->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="ui-btn rounded-lg bg-red-700 px-3 py-1.5 text-white hover:bg-red-600">
                                                    Delete Permanen
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
