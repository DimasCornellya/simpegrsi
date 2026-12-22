import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

export default function Index({ documents, can }) {
    const [editing, setEditing] = useState(null);
    const [name, setName] = useState('');
    const [file, setFile] = useState(null);
    const [errors, setErrors] = useState({});

    function submit(event) {
        event.preventDefault();
        const data = { nama_dokumen: name, file };
        const options = { forceFormData: true, onError: setErrors, onSuccess: () => { setEditing(null); setName(''); setFile(null); setErrors({}); } };
        editing ? router.put(`/master-data/dokumen-kepegawaian/${editing.id}`, data, options) : router.post('/master-data/dokumen-kepegawaian', data, options);
    }

    return <main className="mx-auto max-w-3xl p-8">
        <Head title="Dokumen Kepegawaian" />
        <h1 className="mb-6 text-2xl font-bold">Dokumen Kepegawaian</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4">
            <label>Nama dokumen<input className="mt-1 block w-full rounded border p-2" value={name} onChange={e => setName(e.target.value)} required maxLength="255" /></label>
            {errors.nama_dokumen && <p role="alert">{errors.nama_dokumen}</p>}
            <label>File PDF{editing && ' (opsional jika tidak diganti)'}<input className="mt-1 block w-full rounded border p-2" type="file" accept="application/pdf,.pdf" required={!editing} onChange={e => setFile(e.target.files?.[0] ?? null)} /></label>
            {errors.file && <p role="alert">{errors.file}</p>}
            <div className="flex gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={() => { setEditing(null); setName(''); setFile(null); }}>Batal</button>}</div>
        </form>}
        <ul className="divide-y rounded border">{documents.map(document => <li key={document.id} className="flex items-center justify-between gap-3 p-3"><span>{document.nama_dokumen}</span><span className="flex gap-3">{can.view && <a href={`/master-data/dokumen-kepegawaian/${document.id}/download`}>Unduh PDF</a>}{can.update && <button onClick={() => { setEditing(document); setName(document.nama_dokumen); setFile(null); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm(`Hapus ${document.nama_dokumen}?`) && router.delete(`/master-data/dokumen-kepegawaian/${document.id}`)}>Hapus</button>}</span></li>)}{documents.length === 0 && <li className="p-3">Belum ada dokumen.</li>}</ul>
    </main>;
}
