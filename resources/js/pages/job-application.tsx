import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Head, useForm, usePage } from '@inertiajs/react';
import { BriefcaseBusiness, CheckCircle2, ClipboardCheck, Send } from 'lucide-react';
import type { FormEvent, ReactNode } from 'react';

type ApplicationForm = {
    full_name: string;
    email: string;
    phone: string;
    position: string;
    education: string;
    experience: string;
    portfolio_url: string;
    cover_letter: string;
};

type PageProps = {
    flash?: {
        success?: string;
    };
};

const benefits = [
    'Lamaran langsung tersimpan ke database',
    'Data kandidat otomatis dikirim ke workflow n8n',
    'Tanpa login, tanpa CRUD, hanya form penerimaan',
];

export default function JobApplication() {
    const { flash } = usePage<PageProps>().props;
    const { data, setData, post, processing, errors, reset } = useForm<ApplicationForm>({
        full_name: '',
        email: '',
        phone: '',
        position: '',
        education: '',
        experience: '',
        portfolio_url: '',
        cover_letter: '',
    });

    const submit = (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();

        post('/lamar', {
            preserveScroll: true,
            onSuccess: () => reset(),
        });
    };

    return (
        <>
            <Head title="Penerimaan Lamaran Kerja" />

            <main className="min-h-screen bg-[#f7f8f4] text-[#17211b]">
                <section className="border-b border-[#d9dfd2] bg-[#eef3e8]">
                    <div className="mx-auto grid min-h-[42vh] max-w-6xl gap-10 px-5 py-10 md:grid-cols-[0.95fr_1.05fr] md:items-center md:px-8">
                        <div className="space-y-6">
                            <div className="inline-flex items-center gap-2 rounded-md border border-[#c4d0bb] bg-white px-3 py-2 text-sm font-medium text-[#31533a]">
                                <BriefcaseBusiness className="size-4" />
                                Penerimaan Kandidat Baru
                            </div>

                            <div className="space-y-4">
                                <h1 className="max-w-2xl text-4xl font-semibold tracking-normal text-[#17211b] md:text-6xl">
                                    Form Lamaran Kerja
                                </h1>
                                <p className="max-w-xl text-base leading-7 text-[#516151] md:text-lg">
                                    Kandidat mengisi data lamaran satu kali. Sistem menyimpan data ke database dan mengirim notifikasi ke n8n untuk proses HR berikutnya.
                                </p>
                            </div>
                        </div>

                        <div className="rounded-lg border border-[#d9dfd2] bg-white p-5 shadow-sm">
                            <div className="flex items-center gap-3 border-b border-[#edf0e9] pb-4">
                                <div className="flex size-11 items-center justify-center rounded-md bg-[#31533a] text-white">
                                    <ClipboardCheck className="size-5" />
                                </div>
                                <div>
                                    <p className="font-semibold">Alur penerimaan</p>
                                    <p className="text-sm text-[#6a7668]">Sederhana dan siap otomatisasi.</p>
                                </div>
                            </div>

                            <div className="mt-4 grid gap-3">
                                {benefits.map((benefit) => (
                                    <div key={benefit} className="flex items-start gap-3 rounded-md bg-[#f7f8f4] p-3 text-sm text-[#40503f]">
                                        <CheckCircle2 className="mt-0.5 size-4 shrink-0 text-[#31533a]" />
                                        <span>{benefit}</span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </section>

                <section className="mx-auto max-w-6xl px-5 py-10 md:px-8">
                    <div className="grid gap-8 lg:grid-cols-[0.72fr_1.28fr]">
                        <aside className="space-y-4">
                            <h2 className="text-2xl font-semibold">Data kandidat</h2>
                            <p className="text-sm leading-6 text-[#5f6d5d]">
                                Isi data utama kandidat. Setelah dikirim, data masuk ke tabel job_applications dan payload dikirim ke webhook n8n bila sudah disetel di environment.
                            </p>
                        </aside>

                        <form onSubmit={submit} className="rounded-lg border border-[#d9dfd2] bg-white p-5 shadow-sm md:p-7">
                            {flash?.success && (
                                <div className="mb-6 rounded-md border border-[#b6d8bd] bg-[#eff9f0] px-4 py-3 text-sm font-medium text-[#24572d]">
                                    {flash.success}
                                </div>
                            )}

                            <div className="grid gap-5 md:grid-cols-2">
                                <Field label="Nama lengkap" error={errors.full_name}>
                                    <Input value={data.full_name} onChange={(event) => setData('full_name', event.target.value)} placeholder="Nama kandidat" />
                                </Field>

                                <Field label="Email" error={errors.email}>
                                    <Input type="email" value={data.email} onChange={(event) => setData('email', event.target.value)} placeholder="nama@email.com" />
                                </Field>

                                <Field label="Nomor telepon" error={errors.phone}>
                                    <Input value={data.phone} onChange={(event) => setData('phone', event.target.value)} placeholder="08xxxxxxxxxx" />
                                </Field>

                                <Field label="Posisi yang dilamar" error={errors.position}>
                                    <Input value={data.position} onChange={(event) => setData('position', event.target.value)} placeholder="Contoh: Staff Administrasi" />
                                </Field>

                                <Field label="Pendidikan terakhir" error={errors.education}>
                                    <Input value={data.education} onChange={(event) => setData('education', event.target.value)} placeholder="Contoh: S1 Manajemen" />
                                </Field>

                                <Field label="Pengalaman" error={errors.experience}>
                                    <Input value={data.experience} onChange={(event) => setData('experience', event.target.value)} placeholder="Contoh: 2 tahun" />
                                </Field>

                                <Field label="Link CV atau portofolio" error={errors.portfolio_url} className="md:col-span-2">
                                    <Input value={data.portfolio_url} onChange={(event) => setData('portfolio_url', event.target.value)} placeholder="https://..." />
                                </Field>

                                <Field label="Ringkasan kandidat" error={errors.cover_letter} className="md:col-span-2">
                                    <textarea
                                        value={data.cover_letter}
                                        onChange={(event) => setData('cover_letter', event.target.value)}
                                        placeholder="Tuliskan keahlian, ketersediaan, atau catatan singkat kandidat."
                                        className="border-input placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 min-h-32 w-full rounded-md border bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
                                    />
                                </Field>
                            </div>

                            <div className="mt-6 flex justify-end">
                                <Button type="submit" disabled={processing} className="h-11 min-w-40 bg-[#31533a] hover:bg-[#263f2d]">
                                    <Send className="size-4" />
                                    {processing ? 'Mengirim...' : 'Kirim lamaran'}
                                </Button>
                            </div>
                        </form>
                    </div>
                </section>
            </main>
        </>
    );
}

function Field({
    label,
    error,
    className = '',
    children,
}: {
    label: string;
    error?: string;
    className?: string;
    children: ReactNode;
}) {
    return (
        <div className={`space-y-2 ${className}`}>
            <Label>{label}</Label>
            {children}
            <InputError message={error} />
        </div>
    );
}
