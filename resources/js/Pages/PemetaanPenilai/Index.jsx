import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

export default function Index({ mappings, employees, can }) {
    const empty = { penilai_no_induk: '', pegawai_no_induk: '' };
    const [form, setForm] = useState(empty);
    const [editing, setEditing] = useState(null);
    const [errors, setErrors] = useState({});
    const [requestError, setRequestError] = useState('');

    function submit(event) {
        event.preventDefault();
        const options = { onError: setErrors, onSuccess: () => { setForm(empty); setEditing(null); setErrors({}); setRequestError(''); }, onHttpException: () => setRequestError('Tidak dapat menyimpan pemetaan. Coba lagi.') };
        editing ? router.put(`/master-data/pemetaan-penilai/${editing.id}`, form, options) : router.post('/master-data/pemetaan-penilai', form, options);
    }

    return <main className="mx-auto max-w-4xl p-8">
        <Head title="Pemetaan Penilai" /><h1 className="mb-6 text-2xl font-bold">Pemetaan Penilai</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 md:grid-cols-2">
            {[['penilai_no_induk', 'Penilai'], ['pegawai_no_induk', 'Pegawai yang Dinilai']].map(([key, label]) => <label key={key}>{label}<select className="mt-1 block w-full rounded border p-2" value={form[key]} onChange={e => setForm({ ...form, [key]: e.target.value })} required><option value="">Pilih {label.toLowerCase()}</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select>{errors[key] && <span role="alert">{errors[key]}</span>}</label>)}
            {requestError && <p role="alert" className="md:col-span-2">{requestError}</p>}
            <div className="flex gap-2 md:col-span-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={() => { setForm(empty); setEditing(null); }}>Batal</button>}</div>
        </form>}
        <ul className="divide-y rounded border">{mappings.map(mapping => <li key={mapping.id} className="flex items-center justify-between gap-3 p-3"><span>{mapping.penilai?.nama_lengkap} <span aria-hidden="true">→</span> {mapping.pegawai_yang_dinilai?.nama_lengkap}</span><span className="flex gap-3">{can.update && <button onClick={() => { setEditing(mapping); setForm({ penilai_no_induk: mapping.penilai_no_induk, pegawai_no_induk: mapping.pegawai_no_induk }); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus pemetaan ini?') && router.delete(`/master-data/pemetaan-penilai/${mapping.id}`)}>Hapus</button>}</span></li>)}{mappings.length === 0 && <li className="p-3">Belum ada pemetaan.</li>}</ul>
    </main>;
}
