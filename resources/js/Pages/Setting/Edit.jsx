import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const toggles = [
    ['site_active', 'Aplikasi Aktif'],
    ['registration_enabled', 'Pendaftaran Pengguna Aktif'],
    ['login_enabled', 'Login Aktif'],
    ['password_reset_enabled', 'Reset Password Aktif'],
    ['sso_enabled', 'SSO Aktif'],
];

export default function Edit({ settings, can }) {
    const [form, setForm] = useState(settings);
    const [errors, setErrors] = useState({});

    function submit(event) {
        event.preventDefault();
        router.put('/pengaturan', form, { onError: setErrors });
    }

    return <main className="mx-auto max-w-3xl p-6">
        <Head title="Pengaturan Aplikasi" />
        <h1 className="mb-5 text-2xl font-bold">Pengaturan Aplikasi</h1>
        <form onSubmit={submit} className="grid gap-4 rounded border p-4">
            <label>Nama Aplikasi<input className="mt-1 block w-full rounded border p-2" value={form.site_name} onChange={event => setForm({ ...form, site_name: event.target.value })} disabled={!can.update} />{errors.site_name && <span role="alert">{errors.site_name}</span>}</label>
            <label>Nama Bendahara<input className="mt-1 block w-full rounded border p-2" value={form.nama_bendahara} onChange={event => setForm({ ...form, nama_bendahara: event.target.value })} disabled={!can.update} />{errors.nama_bendahara && <span role="alert">{errors.nama_bendahara}</span>}</label>
            {toggles.map(([key, label]) => <label key={key} className="flex items-center gap-2"><input type="checkbox" checked={form[key]} onChange={event => setForm({ ...form, [key]: event.target.checked })} disabled={!can.update} />{label}</label>)}
            <button className="w-fit rounded bg-blue-700 px-4 py-2 text-white disabled:opacity-50" disabled={!can.update}>Simpan</button>
        </form>
    </main>;
}
