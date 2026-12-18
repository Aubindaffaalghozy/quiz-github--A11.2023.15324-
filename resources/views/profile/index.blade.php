<x-layouts.app title="Profile & Ganti Password">

    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">
            Profile Saya
        </h2>

        {{-- Pesan Sukses --}}
        @if (session('success'))
            <div class="alert alert-success mb-6 shadow-sm">
                <i class="fas fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- Informasi Akun --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200 mb-6">
            <div class="card-body p-6">
                <h3 class="font-bold text-slate-800 text-lg mb-4">Informasi Akun</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-slate-500 block">Nama</span>
                        <span class="font-semibold text-slate-800">{{ $user->nama }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Email</span>
                        <span class="font-semibold text-slate-800">{{ $user->email }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Role</span>
                        <span class="inline-block mt-1 px-3 py-0.5 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700 uppercase">
                            {{ $user->role }}
                        </span>
                    </div>
                    @if($user->no_rm)
                        <div>
                            <span class="text-slate-500 block">No. Rekam Medis</span>
                            <span class="font-semibold text-slate-800">{{ $user->no_rm }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-6">
                <h3 class="font-bold text-slate-800 text-lg mb-4">Ganti Password</h3>

                <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="current_password"
                               placeholder="Masukkan password lama..."
                               class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('current_password') border-red-500 @enderror">
                        @error('current_password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password"
                               placeholder="Minimal 8 karakter..."
                               class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password_confirmation"
                               placeholder="Ulangi password baru..."
                               class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password_confirmation') border-red-500 @enderror">
                        @error('password_confirmation')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-white font-semibold text-sm transition">
                            <i class="fas fa-key mr-1"></i>
                            Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-layouts.app>