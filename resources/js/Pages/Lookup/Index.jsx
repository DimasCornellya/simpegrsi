import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

export default function Index({ lookup, label, field, idField, records, can }) {
    const [name, setName] = useState('');
    const [editing, setEditing] = useState(null);
    const [errors, setErrors] = useState({});
    function submit(event) {
        event.preventDefault();
        const options = { onError: setErrors, onSuccess: () => { setName(''); setEditing(null); setErrors({}); } };
        editing ? router.put(`/master-data/${lookup}/${editing[idField]}`, { [field]: name }, options) : router.post(`/master-data/${lookup}`, { [field]: name }, options);
    }
    return <main className="mx-auto max-w-3xl p-8">
        <Head title={`Data ${label}`} /><h1 className="mb-6 text-2xl font-bold">Data {label}</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 flex gap-2">
            <label className="sr-only" htmlFor="lookup-name">Nama {label.toLowerCase()}</label><input id="lookup-name" className="rounded border p-2" value={name} onChange={e => setName(e.target.value)} required maxLength="255" />
            <button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>
            {editing && <button type="button" onClick={() => { setEditing(null); setName(''); }}>Batal</button>}{errors[field] && <p role="alert">{errors[field]}</p>}
        </form>}
        <ul className="divide-y rounded border">{records.map(record => <li key={record[idField]} className="flex items-center justify-between p-3"><span>{record[field]}</span><span className="flex gap-3">
            {can.update && <button onClick={() => { setEditing(record); setName(record[field]); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm(`Hapus data ${label.toLowerCase()} ini?`) && router.delete(`/master-data/${lookup}/${record[idField]}`)}>Hapus</button>}
        </span></li>)}{records.length === 0 && <li className="p-3">Belum ada data {label.toLowerCase()}.</li>}</ul>
    </main>;
}
