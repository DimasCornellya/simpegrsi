import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

export default function Index({ agamas, can }) {
    const [name, setName] = useState('');
    const [editing, setEditing] = useState(null);
    const [errors, setErrors] = useState({});

    function submit(event) {
        event.preventDefault();
        const options = { onError: setErrors, onSuccess: () => { setName(''); setEditing(null); setErrors({}); } };
        editing
            ? router.put(`/master-data/agama/${editing.id_agama}`, { nama_agama: name }, options)
            : router.post('/master-data/agama', { nama_agama: name }, options);
    }

    return <main className="mx-auto max-w-3xl p-8">
        <Head title="Data Agama" />
        <h1 className="mb-6 text-2xl font-bold">Data Agama</h1>
        {can.create && <form onSubmit={submit} className="mb-6 flex gap-2">
            <label className="sr-only" htmlFor="nama-agama">Nama agama</label>
            <input id="nama-agama" className="rounded border p-2" value={name} onChange={e => setName(e.target.value)} required maxLength="255" />
            <button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>
            {editing && <button type="button" onClick={() => { setEditing(null); setName(''); }}>Batal</button>}
            {errors.nama_agama && <p role="alert">{errors.nama_agama}</p>}
        </form>}
        <ul className="divide-y rounded border">
            {agamas.map(agama => <li key={agama.id_agama} className="flex items-center justify-between p-3">
                <span>{agama.nama_agama}</span>
                <span className="flex gap-3">
                    {can.update && <button onClick={() => { setEditing(agama); setName(agama.nama_agama); }}>Ubah</button>}
                    {can.delete && <button onClick={() => window.confirm('Hapus data agama ini?') && router.delete(`/master-data/agama/${agama.id_agama}`)}>Hapus</button>}
                </span>
            </li>)}
            {agamas.length === 0 && <li className="p-3">Belum ada data agama.</li>}
        </ul>
    </main>;
}
