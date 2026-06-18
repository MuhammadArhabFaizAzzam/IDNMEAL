@extends('app')

@section('content')
<main class="min-h-screen bg-[#f7f8f4] text-[#17211b]">
    <!-- Header Section -->
    <section class="border-b border-[#d9dfd2] bg-[#eef3e8]">
        <div class="mx-auto grid min-h-[42vh] max-w-6xl gap-10 px-5 py-10 md:grid-cols-[0.95fr_1.05fr] md:items-center md:px-8">
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 rounded-md border border-[#c4d0bb] bg-white px-3 py-2 text-sm font-medium text-[#31533a]">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-[#31533a] text-white">💼</span>
                    Penerimaan Kandidat Baru
                </div>
                <div class="space-y-4">
                    <h1 class="max-w-2xl text-4xl font-semibold tracking-normal text-[#17211b] md:text-6xl">
                        Bergabunglah Dengan Tim Kami
                    </h1>
                    <p class="max-w-xl text-base leading-7 text-[#516151] md:text-lg">
                        Isi formulir lamaran kerja lengkap. Data Anda akan disimpan ke database dan dikirim ke sistem HR untuk proses selanjutnya.
                    </p>
                </div>
            </div>
            <div class="rounded-lg border border-[#d9dfd2] bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3 border-b border-[#edf0e9] pb-4">
                    <div class="flex h-11 w-11 items-center justify-center rounded-md bg-[#31533a] text-white">✓</div>
                    <div>
                        <p class="font-semibold">Alur penerimaan</p>
                        <p class="text-sm text-[#6a7668]">Sederhana dan siap otomatisasi.</p>
                    </div>
                </div>
                <div class="mt-4 grid gap-3">
                    <div class="flex items-start gap-3 rounded-md bg-[#f7f8f4] p-3 text-sm text-[#40503f]">
                        <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#31533a] text-white">✓</span>
                        Lamaran langsung tersimpan ke database
                    </div>
                    <div class="flex items-start gap-3 rounded-md bg-[#f7f8f4] p-3 text-sm text-[#40503f]">
                        <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#31533a] text-white">✓</span>
                        Data kandidat otomatis dikirim ke workflow n8n
                    </div>
                    <div class="flex items-start gap-3 rounded-md bg-[#f7f8f4] p-3 text-sm text-[#40503f]">
                        <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#31533a] text-white">✓</span>
                        Validasi real-time dan preview file langsung
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Form Section -->
    <section class="mx-auto max-w-6xl px-5 py-10 md:px-8">
        <div class="rounded-lg border border-[#d9dfd2] bg-white p-5 shadow-sm md:p-7">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 rounded-md border border-[#b6d8bd] bg-[#eff9f0] px-4 py-3 text-sm font-medium text-[#24572d]">
                    ✓ {{ session('success') }}
                </div>
            @endif

            <!-- Form with Steps -->
            <form method="POST" action="{{ route('job-applications.store') }}" enctype="multipart/form-data" id="jobApplicationForm">
                @csrf
                <div class="mb-8 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="step-indicator active h-10 w-10 rounded-full bg-[#31533a] text-center text-sm font-bold text-white leading-10">1</div>
                        <span class="step-label text-sm font-medium text-[#31533a]">Data Pribadi</span>
                    </div>
                    <div class="flex-1 mx-4 h-1 bg-[#d9dfd2]"></div>
                    <div class="flex items-center gap-2">
                        <div class="step-indicator h-10 w-10 rounded-full border-2 border-[#d9dfd2] text-center text-sm font-bold text-[#6a7668] leading-10">2</div>
                        <span class="step-label text-sm font-medium text-[#6a7668]">Pengalaman & Skill</span>
                    </div>
                    <div class="flex-1 mx-4 h-1 bg-[#d9dfd2]"></div>
                    <div class="flex items-center gap-2">
                        <div class="step-indicator h-10 w-10 rounded-full border-2 border-[#d9dfd2] text-center text-sm font-bold text-[#6a7668] leading-10">3</div>
                        <span class="step-label text-sm font-medium text-[#6a7668]">File & Persetujuan</span>
                    </div>
                </div>

                <!-- Step 1: Data Pribadi -->
                <div class="step-content" data-step="1">
                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Nama Lengkap *</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" placeholder="Nama lengkap Anda" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50 field-validation" required />
                            <p class="text-sm text-red-600">{{ $errors->first('full_name') }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50 field-validation" required />
                            <p class="text-sm text-red-600">{{ $errors->first('email') }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Nomor Telepon *</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="08XXXXXXXXXX" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50 field-validation" required />
                            <p class="text-sm text-red-600">{{ $errors->first('phone') }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Alamat</label>
                            <input type="text" name="address" value="{{ old('address') }}" placeholder="Jalan, kota, provinsi" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                            <p class="text-sm text-red-600">{{ $errors->first('address') }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">NISN (Nomor Induk Siswa/Pegawai)</label>
                            <input type="text" name="nisn" value="{{ old('nisn') }}" placeholder="NISN (opsional)" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                            <p class="text-sm text-red-600">{{ $errors->first('nisn') }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Posisi yang Dilamar *</label>
                            <select name="position" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50 field-validation" required>
                                <option value="">-- Pilih Posisi --</option>
                                <option value="Frontend Developer" {{ old('position') == 'Frontend Developer' ? 'selected' : '' }}>Frontend Developer</option>
                                <option value="Backend Developer" {{ old('position') == 'Backend Developer' ? 'selected' : '' }}>Backend Developer</option>
                                <option value="Full Stack Developer" {{ old('position') == 'Full Stack Developer' ? 'selected' : '' }}>Full Stack Developer</option>
                                <option value="UI/UX Designer" {{ old('position') == 'UI/UX Designer' ? 'selected' : '' }}>UI/UX Designer</option>
                                <option value="Product Manager" {{ old('position') == 'Product Manager' ? 'selected' : '' }}>Product Manager</option>
                                <option value="Data Analyst" {{ old('position') == 'Data Analyst' ? 'selected' : '' }}>Data Analyst</option>
                                <option value="DevOps Engineer" {{ old('position') == 'DevOps Engineer' ? 'selected' : '' }}>DevOps Engineer</option>
                            </select>
                            <p class="text-sm text-red-600">{{ $errors->first('position') }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Pendidikan Terakhir</label>
                            <select name="education" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50">
                                <option value="">-- Pilih Pendidikan --</option>
                                <option value="SMA/SMK" {{ old('education') == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                                <option value="Diploma" {{ old('education') == 'Diploma' ? 'selected' : '' }}>Diploma</option>
                                <option value="S1" {{ old('education') == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                                <option value="S2" {{ old('education') == 'S2' ? 'selected' : '' }}>S2 (Master)</option>
                                <option value="S3" {{ old('education') == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                            </select>
                            <p class="text-sm text-red-600">{{ $errors->first('education') }}</p>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Pengalaman (Ringkas)</label>
                            <input type="text" name="experience" value="{{ old('experience') }}" placeholder="Misal: 2 tahun di perusahaan XYZ" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                            <p class="text-sm text-red-600">{{ $errors->first('experience') }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="button" class="next-step-btn ml-auto rounded-md bg-[#31533a] px-6 py-2 text-sm font-medium text-white hover:bg-[#254229]">
                            Lanjut ke Langkah 2 →
                        </button>
                    </div>
                </div>

                <!-- Step 2: Pengalaman & Skill -->
                <div class="step-content hidden" data-step="2">
                    <div class="space-y-5">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Pengalaman Kerja Detail</label>
                            <textarea name="work_experience" placeholder="Jelaskan pengalaman kerja Anda, proyek yang telah dikerjakan, tanggung jawab di setiap posisi..." class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" rows="5">{{ old('work_experience') }}</textarea>
                            <p class="text-xs text-[#6a7668]">Maks 2000 karakter</p>
                            <p class="text-sm text-red-600">{{ $errors->first('work_experience') }}</p>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Skill & Keahlian</label>
                            <textarea name="skills" placeholder="Tuliskan skill Anda, misal: JavaScript, React, Node.js, PostgreSQL, Docker..." class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" rows="4">{{ old('skills') }}</textarea>
                            <p class="text-xs text-[#6a7668]">Gunakan koma atau baris baru untuk memisahkan skill</p>
                            <p class="text-sm text-red-600">{{ $errors->first('skills') }}</p>
                        </div>

                        <div class="grid gap-5 md:grid-cols-2">
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-[#2f3d32]">Gaji yang Diharapkan</label>
                                <input type="text" name="expected_salary" value="{{ old('expected_salary') }}" placeholder="Misal: 5-10 juta" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                                <p class="text-sm text-red-600">{{ $errors->first('expected_salary') }}</p>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-[#2f3d32]">Tanggal Tersedia Bekerja</label>
                                <input type="date" name="available_date" value="{{ old('available_date') }}" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                                <p class="text-sm text-red-600">{{ $errors->first('available_date') }}</p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Surat Lamaran / Cover Letter</label>
                            <textarea name="cover_letter" placeholder="Jelaskan mengapa Anda tertarik dengan posisi ini..." class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" rows="4">{{ old('cover_letter') }}</textarea>
                            <p class="text-xs text-[#6a7668]">Maks 2000 karakter</p>
                            <p class="text-sm text-red-600">{{ $errors->first('cover_letter') }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="button" class="prev-step-btn rounded-md border border-[#d9dfd2] px-6 py-2 text-sm font-medium text-[#31533a] hover:bg-[#f7f8f4]">
                            ← Kembali ke Langkah 1
                        </button>
                        <button type="button" class="next-step-btn ml-auto rounded-md bg-[#31533a] px-6 py-2 text-sm font-medium text-white hover:bg-[#254229]">
                            Lanjut ke Langkah 3 →
                        </button>
                    </div>
                </div>

                <!-- Step 3: File & Persetujuan -->
                <div class="step-content hidden" data-step="3">
                    <div class="space-y-5">
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Upload Portfolio / CV (PDF, JPG, PNG)</label>
                            <div class="relative">
                                <input type="file" name="portfolio_file" id="portfolioFile" class="w-full rounded-md border-2 border-dashed border-[#d9dfd2] px-4 py-8 text-center text-sm outline-none transition focus:border-ring focus:ring-ring/50" accept=".pdf,.jpg,.jpeg,.png" />
                                <p class="absolute left-4 top-10 text-xs text-[#6a7668]">Drag & drop atau klik untuk memilih file (Max 10MB)</p>
                            </div>
                            <p class="text-sm text-red-600">{{ $errors->first('portfolio_file') }}</p>
                        </div>

                        <!-- File Preview -->
                        <div id="filePreview" class="hidden space-y-2">
                            <label class="block text-sm font-medium text-[#2f3d32]">Preview File</label>
                            <div class="rounded-md border border-[#d9dfd2] bg-[#f7f8f4] p-4">
                                <div id="previewContent"></div>
                                <button type="button" id="clearFileBtn" class="mt-3 rounded-md bg-red-100 px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-200">
                                    Hapus File
                                </button>
                            </div>
                        </div>

                        <div class="space-y-3 rounded-md border border-[#c4d0bb] bg-[#f9faf8] p-4">
                            <div class="flex items-start gap-3">
                                <input type="checkbox" id="agreeTerms" class="mt-1" required />
                                <label for="agreeTerms" class="text-sm text-[#2f3d32]">
                                    Saya memahami bahwa data saya akan disimpan di database dan dikirim ke sistem HR untuk proses lebih lanjut.
                                </label>
                            </div>
                            <div class="flex items-start gap-3">
                                <input type="checkbox" id="agreePrivacy" class="mt-1" required />
                                <label for="agreePrivacy" class="text-sm text-[#2f3d32]">
                                    Saya telah membaca dan menyetujui kebijakan privasi dan syarat ketentuan.
                                </label>
                            </div>
                        </div>

                        <p class="text-xs text-[#6a7668]">✓ Data Anda aman dan hanya digunakan untuk proses rekrutmen.</p>
                    </div>

                    <div class="mt-6 flex gap-3">
                        <button type="button" class="prev-step-btn rounded-md border border-[#d9dfd2] px-6 py-2 text-sm font-medium text-[#31533a] hover:bg-[#f7f8f4]">
                            ← Kembali ke Langkah 2
                        </button>
                        <button type="submit" id="submitBtn" class="ml-auto rounded-md bg-[#31533a] px-6 py-2 text-sm font-medium text-white hover:bg-[#254229] disabled:opacity-50 disabled:cursor-not-allowed">
                            Kirim Lamaran ✓
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Features Section -->
    <section class="border-t border-[#d9dfd2] bg-gradient-to-b from-white to-[#f7f8f4] py-16">
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-semibold text-[#17211b] mb-4">Mengapa Melamar Melalui Platform Kami?</h2>
                <p class="text-lg text-[#516151] max-w-2xl mx-auto">Sistem rekrutmen modern yang dirancang untuk kemudahan Anda dan efisiensi tim HR kami.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="rounded-lg border border-[#d9dfd2] bg-white p-6 shadow-sm hover:shadow-md transition">
                    <div class="h-12 w-12 rounded-md bg-[#31533a] text-white flex items-center justify-center text-xl mb-4">⚡</div>
                    <h3 class="font-semibold text-[#17211b] mb-2">Proses Cepat</h3>
                    <p class="text-sm text-[#516151]">Formulir multi-step yang intuitif membuat pengisian data lebih mudah dan terstruktur.</p>
                </div>

                <div class="rounded-lg border border-[#d9dfd2] bg-white p-6 shadow-sm hover:shadow-md transition">
                    <div class="h-12 w-12 rounded-md bg-[#31533a] text-white flex items-center justify-center text-xl mb-4">🔒</div>
                    <h3 class="font-semibold text-[#17211b] mb-2">Data Aman</h3>
                    <p class="text-sm text-[#516151]">Data Anda disimpan aman di database terenkripsi dan hanya diakses oleh tim HR.</p>
                </div>

                <div class="rounded-lg border border-[#d9dfd2] bg-white p-6 shadow-sm hover:shadow-md transition">
                    <div class="h-12 w-12 rounded-md bg-[#31533a] text-white flex items-center justify-center text-xl mb-4">📧</div>
                    <h3 class="font-semibold text-[#17211b] mb-2">Notifikasi Real-time</h3>
                    <p class="text-sm text-[#516151]">Tim HR mendapat notifikasi instan saat Anda mengirim lamaran untuk respons cepat.</p>
                </div>

                <div class="rounded-lg border border-[#d9dfd2] bg-white p-6 shadow-sm hover:shadow-md transition">
                    <div class="h-12 w-12 rounded-md bg-[#31533a] text-white flex items-center justify-center text-xl mb-4">📋</div>
                    <h3 class="font-semibold text-[#17211b] mb-2">Validasi Otomatis</h3>
                    <p class="text-sm text-[#516151]">Sistem validasi real-time memastikan data Anda lengkap sebelum dikirim.</p>
                </div>

                <div class="rounded-lg border border-[#d9dfd2] bg-white p-6 shadow-sm hover:shadow-md transition">
                    <div class="h-12 w-12 rounded-md bg-[#31533a] text-white flex items-center justify-center text-xl mb-4">👁️</div>
                    <h3 class="font-semibold text-[#17211b] mb-2">Preview File</h3>
                    <p class="text-sm text-[#516151]">Lihat preview file Anda sebelum mengirim untuk memastikan file yang tepat.</p>
                </div>

                <div class="rounded-lg border border-[#d9dfd2] bg-white p-6 shadow-sm hover:shadow-md transition">
                    <div class="h-12 w-12 rounded-md bg-[#31533a] text-white flex items-center justify-center text-xl mb-4">🎯</div>
                    <h3 class="font-semibold text-[#17211b] mb-2">Peluang Lebih Besar</h3>
                    <p class="text-sm text-[#516151]">Data lengkap dan terstruktur meningkatkan kesempatan Anda untuk diterima.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-[#f7f8f4]">
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-semibold text-[#17211b] mb-4">Apa Kata Mereka</h2>
                <p class="text-lg text-[#516151] max-w-2xl mx-auto">Kandidat yang telah berhasil melamar melalui platform kami.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="rounded-lg border border-[#d9dfd2] bg-white p-6 shadow-sm">
                    <div class="flex gap-1 mb-3">
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                    </div>
                    <p class="text-sm text-[#516151] mb-4 italic">"Prosesnya sangat mudah dan cepat. Saya langsung mendapat respons dari tim HR dalam 2 hari."</p>
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-[#31533a] text-white flex items-center justify-center">👨</div>
                        <div>
                            <p class="font-semibold text-sm text-[#17211b]">Ahmad Rizki</p>
                            <p class="text-xs text-[#6a7668]">Frontend Developer</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg border border-[#d9dfd2] bg-white p-6 shadow-sm">
                    <div class="flex gap-1 mb-3">
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                    </div>
                    <p class="text-sm text-[#516151] mb-4 italic">"Preview file membantu saya memastikan CV terbaik saya dikirim. Berhasil dapat interview!"</p>
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-[#31533a] text-white flex items-center justify-center">👩</div>
                        <div>
                            <p class="font-semibold text-sm text-[#17211b]">Siti Nurhaliza</p>
                            <p class="text-xs text-[#6a7668]">UI/UX Designer</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg border border-[#d9dfd2] bg-white p-6 shadow-sm">
                    <div class="flex gap-1 mb-3">
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                        <span class="text-yellow-400">★</span>
                    </div>
                    <p class="text-sm text-[#516151] mb-4 italic">"Formulir detail ini membuat saya bisa showcase pengalaman saya dengan lebih baik."</p>
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-full bg-[#31533a] text-white flex items-center justify-center">👨</div>
                        <div>
                            <p class="font-semibold text-sm text-[#17211b]">Budi Santoso</p>
                            <p class="text-xs text-[#6a7668]">Backend Developer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-12 bg-[#31533a] text-white">
        <div class="mx-auto max-w-4xl px-5 text-center md:px-8">
            <h2 class="text-2xl md:text-3xl font-semibold mb-4">Siap Bergabung Dengan Kami?</h2>
            <p class="text-base text-[#e0e6de] mb-6">Jangan lewatkan kesempatan untuk menjadi bagian dari tim kami. Isi formulir di atas dan kirim lamaran Anda hari ini.</p>
            <a href="#jobApplicationForm" class="inline-block rounded-md bg-white px-6 py-3 text-sm font-medium text-[#31533a] hover:bg-[#f7f8f4] transition">
                Lihat Formulir Lamaran
            </a>
        </div>
    </section>
</main>

<script>
// Multi-step form logic
let currentStep = 1;
const totalSteps = 3;

document.querySelectorAll('.next-step-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        if (validateStep(currentStep)) {
            currentStep++;
            updateSteps();
        }
    });
});

document.querySelectorAll('.prev-step-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        currentStep--;
        updateSteps();
    });
});

function updateSteps() {
    document.querySelectorAll('.step-content').forEach(content => {
        content.classList.add('hidden');
    });
    document.querySelector(`[data-step="${currentStep}"]`).classList.remove('hidden');

    // Update step indicators
    document.querySelectorAll('.step-indicator').forEach((indicator, idx) => {
        if (idx + 1 < currentStep) {
            indicator.classList.add('bg-[#31533a]', 'text-white');
            indicator.classList.remove('border-[#d9dfd2]', 'text-[#6a7668]');
        } else if (idx + 1 === currentStep) {
            indicator.classList.add('bg-[#31533a]', 'text-white');
            indicator.classList.remove('border-[#d9dfd2]', 'text-[#6a7668]');
        } else {
            indicator.classList.add('border-[#d9dfd2]', 'text-[#6a7668]');
            indicator.classList.remove('bg-[#31533a]', 'text-white');
        }
    });

    // Update step labels
    document.querySelectorAll('.step-label').forEach((label, idx) => {
        if (idx + 1 < currentStep) {
            label.classList.add('text-[#31533a]');
            label.classList.remove('text-[#6a7668]');
        } else if (idx + 1 === currentStep) {
            label.classList.add('text-[#31533a]');
            label.classList.remove('text-[#6a7668]');
        } else {
            label.classList.add('text-[#6a7668]');
            label.classList.remove('text-[#31533a]');
        }
    });
}

function validateStep(step) {
    const fields = document.querySelectorAll(`[data-step="${step}"] .field-validation`);
    let isValid = true;
    fields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
        }
    });
    return isValid;
}

// File preview logic
const portfolioInput = document.getElementById('portfolioFile');
const filePreview = document.getElementById('filePreview');
const previewContent = document.getElementById('previewContent');
const clearFileBtn = document.getElementById('clearFileBtn');

portfolioInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (event) => {
            previewContent.innerHTML = '';
            if (file.type.includes('image')) {
                const img = document.createElement('img');
                img.src = event.target.result;
                img.className = 'max-h-64 rounded-md';
                previewContent.appendChild(img);
            } else if (file.type.includes('pdf')) {
                previewContent.innerHTML = `
                    <div class="flex items-center gap-2">
                        <span class="text-2xl">📄</span>
                        <div>
                            <p class="font-semibold text-[#17211b]">${file.name}</p>
                            <p class="text-xs text-[#6a7668]">${(file.size / 1024 / 1024).toFixed(2)} MB</p>
                        </div>
                    </div>
                `;
            }
            filePreview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});

clearFileBtn?.addEventListener('click', () => {
    portfolioInput.value = '';
    filePreview.classList.add('hidden');
    previewContent.innerHTML = '';
});

// Drag & drop
portfolioInput.addEventListener('dragover', (e) => {
    e.preventDefault();
    portfolioInput.style.borderColor = '#31533a';
});

portfolioInput.addEventListener('dragleave', () => {
    portfolioInput.style.borderColor = '#d9dfd2';
});

portfolioInput.addEventListener('drop', (e) => {
    e.preventDefault();
    portfolioInput.style.borderColor = '#d9dfd2';
    if (e.dataTransfer.files.length) {
        portfolioInput.files = e.dataTransfer.files;
        portfolioInput.dispatchEvent(new Event('change'));
    }
});

// Checkbox validation for submit
document.getElementById('submitBtn').addEventListener('click', (e) => {
    const agreeTerms = document.getElementById('agreeTerms').checked;
    const agreePrivacy = document.getElementById('agreePrivacy').checked;
    if (!agreeTerms || !agreePrivacy) {
        e.preventDefault();
        alert('Silakan setujui semua kebijakan sebelum mengirim lamaran.');
    }
});
</script>
@endsection
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-[#2f3d32]">Nomor telepon</label>
                        <input name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                        <p class="text-sm text-red-600">{{ $errors->first('phone') }}</p>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-[#2f3d32]">Posisi yang dilamar</label>
                        <input name="position" value="{{ old('position') }}" placeholder="Contoh: Staff Administrasi" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                        <p class="text-sm text-red-600">{{ $errors->first('position') }}</p>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-[#2f3d32]">Pendidikan terakhir</label>
                        <input name="education" value="{{ old('education') }}" placeholder="Contoh: S1 Manajemen" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                        <p class="text-sm text-red-600">{{ $errors->first('education') }}</p>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-[#2f3d32]">Pengalaman</label>
                        <input name="experience" value="{{ old('experience') }}" placeholder="Contoh: 2 tahun" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                        <p class="text-sm text-red-600">{{ $errors->first('experience') }}</p>
                    </div>

                    <div class="space-y-2 md:col-span-2">
                        <label class="block text-sm font-medium text-[#2f3d32]">Upload CV / portfolio</label>
                        <input type="file" name="portfolio_file" accept="image/*,application/pdf" class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50" />
                        <p class="mt-1 text-sm text-slate-500">Pilih file JPG, PNG, atau PDF.</p>
                        <p class="text-sm text-red-600">{{ $errors->first('portfolio_file') }}</p>
                    </div>

                    <div class="space-y-2 md:col-span-2">
                        <label class="block text-sm font-medium text-[#2f3d32]">Ringkasan kandidat</label>
                        <textarea name="cover_letter" placeholder="Tuliskan keahlian, ketersediaan, atau catatan singkat kandidat." class="min-h-32 w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm outline-none focus:border-ring focus:ring-ring/50">{{ old('cover_letter') }}</textarea>
                        <p class="text-sm text-red-600">{{ $errors->first('cover_letter') }}</p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="h-11 min-w-[10rem] rounded-md bg-[#31533a] px-4 text-sm font-semibold text-white transition hover:bg-[#263f2d]">
                        Kirim lamaran
                    </button>
                </div>
            </form>
        </div>
    </section>
</main>
@endsection
