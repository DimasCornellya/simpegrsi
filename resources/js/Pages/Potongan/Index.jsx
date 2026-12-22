import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;

export default function Index({ records, can }) {
    const [editing, setEditing] = useState(null);
    const [name, setName] = useState('');
    const [amount, setAmount] = useState('');
    const [errors, setErrors] = useState({});

    function reset() {
        setEditing(null);
        setName('');
        setAmount('');
        setErrors({});
    }

    function submit(event) {
        event.preventDefault();
        const data = { nama_potongan: name, default_jumlah: amount };
        const options = { onError: setErrors, onSuccess: reset };
        editing ? router.put(`/master-data/potongan/${editing.id_potongan}`, data, options) : router.post('/master-data/potongan', data, options);
    }

    return <main className="mx-auto max-w-4xl p-6">
        <Head title="Potongan Gaji" />
        <h1 className="mb-5 text-2xl font-bold">Potongan Gaji</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 sm:grid-cols-3">
            <label>Nama potongan<input className="mt-1 block w-full rounded border p-2" value={name} onChange={event => setName(event.target.value)} required maxLength="255" />{errors.nama_potongan && <span role="alert">{errors.nama_potongan}</span>}</label>
            <label>Jumlah default (Rp)<input className="mt-1 block w-full rounded border p-2" type="number" min="0" step="1" value={amount} onChange={event => setAmount(event.target.value)} required />{errors.default_jumlah && <span role="alert">{errors.default_jumlah}</span>}</label>
            <div className="flex items-end gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={reset}>Batal</button>}</div>
        </form>}
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Nama potongan</th><th className="p-3">Jumlah default</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(record => <tr key={record.id_potongan} className="border-b"><td className="p-3">{record.nama_potongan}</td><td className="p-3">{rupiah(record.default_jumlah)}</td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { setEditing(record); setName(record.nama_potongan); setAmount(String(record.default_jumlah)); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus potongan ini?') && router.delete(`/master-data/potongan/${record.id_potongan}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="3">Belum ada data potongan.</td></tr>}</tbody></table></div>
    </main>;
}
