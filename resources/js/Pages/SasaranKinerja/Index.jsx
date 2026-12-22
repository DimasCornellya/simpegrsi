import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

export default function Index({ records, can }) {
    const empty = { nama_kinerja: '', bobot: '', deskripsi: '' };
    const [form, setForm] = useState(empty);
    const [editing, setEditing] = useState(null);
    const [errors, setErrors] = useState({});

    function submit(event) {
        event.preventDefault();
        const options = { onError: setErrors, onSuccess: () => { setForm(empty); setEditing(null); setErrors({}); } };
        editing ? router.put(`/master-data/sasaran-kinerja/${editing.id}`, form, options) : router.post('/master-data/sasaran-kinerja', form, options);
    }

    return <main className="mx-auto max-w-4xl p-8">
        <Head title="Sasaran Kinerja" /><h1 className="mb-6 text-2xl font-bold">Sasaran Kinerja</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4">
            <label>Nama sasaran<input className="mt-1 block w-full rounded border p-2" value={form.nama_kinerja} onChange={e => setForm({ ...form, nama_kinerja: e.target.value })} required maxLength="255" /></label>
            {errors.nama_kinerja && <p role="alert">{errors.nama_kinerja}</p>}
            <label>Bobot (%)<input type="number" min="0" max="100" step="any" className="mt-1 block w-full rounded border p-2" value={form.bobot} onChange={e => setForm({ ...form, bobot: e.target.value })} required /></label>
            {errors.bobot && <p role="alert">{errors.bobot}</p>}
            <label>Deskripsi<textarea className="mt-1 block w-full rounded border p-2" value={form.deskripsi} onChange={e => setForm({ ...form, deskripsi: e.target.value })} /></label>
            {errors.deskripsi && <p role="alert">{errors.deskripsi}</p>}
            <div className="flex gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={() => { setForm(empty); setEditing(null); }}>Batal</button>}</div>
        </form>}
        <ul className="divide-y rounded border">{records.map(record => <li key={record.id} className="flex items-center justify-between gap-3 p-3"><div><strong>{record.nama_kinerja}</strong><p>{record.bobot}% {record.deskripsi}</p></div><span className="flex gap-3">{can.update && <button onClick={() => { setEditing(record); setForm({ nama_kinerja: record.nama_kinerja, bobot: record.bobot, deskripsi: record.deskripsi ?? '' }); }}>Ubah</button>}{can.delete && <button disabled={record.items_count > 0} title={record.items_count > 0 ? 'Masih dipakai item penilaian' : ''} onClick={() => window.confirm(`Hapus ${record.nama_kinerja}?`) && router.delete(`/master-data/sasaran-kinerja/${record.id}`)}>Hapus</button>}</span></li>)}{records.length === 0 && <li className="p-3">Belum ada sasaran kinerja.</li>}</ul>
    </main>;
}
