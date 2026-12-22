import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;

export default function Index({ records, employees, can }) {
    const [editing, setEditing] = useState(null);
    const [noInduk, setNoInduk] = useState('');
    const [amount, setAmount] = useState('');
    const [errors, setErrors] = useState({});

    function reset() {
        setEditing(null);
        setNoInduk('');
        setAmount('');
        setErrors({});
    }

    function submit(event) {
        event.preventDefault();
        const data = { no_induk: noInduk, gaji_pokok: amount };
        const options = { onError: setErrors, onSuccess: reset };
        editing ? router.put(`/master-data/gaji-pokok/${editing.id_gaji_pokok}`, data, options) : router.post('/master-data/gaji-pokok', data, options);
    }

    return <main className="mx-auto max-w-5xl p-6">
        <Head title="Gaji Pokok" />
        <h1 className="mb-5 text-2xl font-bold">Gaji Pokok</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 sm:grid-cols-3">
            <label>Pegawai<select className="mt-1 block w-full rounded border p-2" value={noInduk} onChange={event => setNoInduk(event.target.value)} required><option value="">Pilih pegawai</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select>{errors.no_induk && <span role="alert">{errors.no_induk}</span>}</label>
            <label>Gaji pokok (Rp)<input className="mt-1 block w-full rounded border p-2" type="number" min="0" step="1" value={amount} onChange={event => setAmount(event.target.value)} required />{errors.gaji_pokok && <span role="alert">{errors.gaji_pokok}</span>}</label>
            <div className="flex items-end gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={reset}>Batal</button>}</div>
        </form>}
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Pegawai</th><th className="p-3">Gaji pokok</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(record => <tr key={record.id_gaji_pokok} className="border-b"><td className="p-3">{record.pegawai?.nama_lengkap ?? record.no_induk}</td><td className="p-3">{rupiah(record.gaji_pokok)}</td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { setEditing(record); setNoInduk(record.no_induk); setAmount(String(record.gaji_pokok)); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus data gaji pokok ini?') && router.delete(`/master-data/gaji-pokok/${record.id_gaji_pokok}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="3">Belum ada data gaji pokok.</td></tr>}</tbody></table></div>
    </main>;
}
