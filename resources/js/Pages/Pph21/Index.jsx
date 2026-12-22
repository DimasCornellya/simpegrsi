import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;
const periodeLabel = value => value ? new Date(`${value}T00:00:00`).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' }) : '';

export default function Index({ records, filters, employees, can }) {
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState({ no_induk: '', periode: '', jumlah_pph21: '' });
    const [errors, setErrors] = useState({});

    function reset() {
        setEditing(null);
        setForm({ no_induk: '', periode: '', jumlah_pph21: '' });
        setErrors({});
    }

    function submit(event) {
        event.preventDefault();
        const data = { no_induk: form.no_induk, periode: form.periode, jumlah_pph21: form.jumlah_pph21 };
        const options = { onError: setErrors, onSuccess: reset };
        editing ? router.put(`/potongan/pph21/${editing.id}`, data, options) : router.post('/potongan/pph21', data, options);
    }

    return <main className="mx-auto max-w-5xl p-6">
        <Head title="Potongan PPh 21" />
        <h1 className="mb-5 text-2xl font-bold">Potongan PPh 21</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 sm:grid-cols-4">
            <label>Pegawai<select className="mt-1 block w-full rounded border p-2" value={form.no_induk} onChange={event => setForm({ ...form, no_induk: event.target.value })} required><option value="">Pilih pegawai</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select>{errors.no_induk && <span role="alert">{errors.no_induk}</span>}</label>
            <label>Periode<input className="mt-1 block w-full rounded border p-2" type="date" value={form.periode} onChange={event => setForm({ ...form, periode: event.target.value })} required />{errors.periode && <span role="alert">{errors.periode}</span>}</label>
            <label>Jumlah PPh 21 (Rp)<input className="mt-1 block w-full rounded border p-2" type="number" min="0" step="1" value={form.jumlah_pph21} onChange={event => setForm({ ...form, jumlah_pph21: event.target.value })} required />{errors.jumlah_pph21 && <span role="alert">{errors.jumlah_pph21}</span>}</label>
            <div className="flex items-end gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={reset}>Batal</button>}</div>
        </form>}
        <form className="mb-4 flex flex-wrap items-end gap-3" onSubmit={event => { event.preventDefault(); const data = new FormData(event.currentTarget); router.get('/potongan/pph21', { no_induk: data.get('no_induk') || undefined, periode: data.get('periode') || undefined }, { preserveState: true }); }}>
            <label>Filter pegawai<select name="no_induk" defaultValue={filters.no_induk ?? ''} className="mt-1 block rounded border p-2"><option value="">Semua pegawai</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select></label>
            <label>Filter bulan<input name="periode" type="month" defaultValue={filters.periode ?? ''} className="mt-1 block rounded border p-2" /></label>
            <button className="rounded border px-4 py-2">Terapkan</button>
        </form>
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Pegawai</th><th className="p-3">Periode</th><th className="p-3">Jumlah</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(record => <tr key={record.id} className="border-b"><td className="p-3">{record.pegawai?.nama_lengkap ?? record.no_induk}</td><td className="p-3">{periodeLabel(record.periode)}</td><td className="p-3">{rupiah(record.jumlah_pph21)}</td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { setEditing(record); setForm({ no_induk: record.no_induk, periode: String(record.periode).slice(0, 10), jumlah_pph21: String(record.jumlah_pph21) }); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus data PPh 21 ini?') && router.delete(`/potongan/pph21/${record.id}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="4">Belum ada data PPh 21.</td></tr>}</tbody></table></div>
    </main>;
}
