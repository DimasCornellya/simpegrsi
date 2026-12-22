import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;

export default function Index({ records, filters, employees, can }) {
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState({ no_induk: '', periode_tahun: '', jumlah_thr: '', keterangan: '' });
    const [errors, setErrors] = useState({});

    function reset() {
        setEditing(null);
        setForm({ no_induk: '', periode_tahun: '', jumlah_thr: '', keterangan: '' });
        setErrors({});
    }

    function submit(event) {
        event.preventDefault();
        const options = { onError: setErrors, onSuccess: reset };
        editing ? router.put(`/thr/${editing.id}`, form, options) : router.post('/thr', form, options);
    }

    return <main className="mx-auto max-w-5xl p-6">
        <Head title="THR Tahunan" />
        <h1 className="mb-5 text-2xl font-bold">THR Tahunan</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 sm:grid-cols-5">
            <label>Pegawai<select className="mt-1 block w-full rounded border p-2" value={form.no_induk} onChange={event => setForm({ ...form, no_induk: event.target.value })} required><option value="">Pilih pegawai</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select>{errors.no_induk && <span role="alert">{errors.no_induk}</span>}</label>
            <label>Tahun<input className="mt-1 block w-full rounded border p-2" type="number" min="1900" max="2100" value={form.periode_tahun} onChange={event => setForm({ ...form, periode_tahun: event.target.value })} required />{errors.periode_tahun && <span role="alert">{errors.periode_tahun}</span>}</label>
            <label>Jumlah THR (Rp)<input className="mt-1 block w-full rounded border p-2" type="number" min="0" step="1" value={form.jumlah_thr} onChange={event => setForm({ ...form, jumlah_thr: event.target.value })} required />{errors.jumlah_thr && <span role="alert">{errors.jumlah_thr}</span>}</label>
            <label>Keterangan<input className="mt-1 block w-full rounded border p-2" value={form.keterangan} onChange={event => setForm({ ...form, keterangan: event.target.value })} />{errors.keterangan && <span role="alert">{errors.keterangan}</span>}</label>
            <div className="flex items-end gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={reset}>Batal</button>}</div>
        </form>}
        <form className="mb-4 flex flex-wrap items-end gap-3" onSubmit={event => { event.preventDefault(); const data = new FormData(event.currentTarget); router.get('/thr', { no_induk: data.get('no_induk') || undefined, periode_tahun: data.get('periode_tahun') || undefined }, { preserveState: true }); }}>
            <label>Filter pegawai<select name="no_induk" defaultValue={filters.no_induk ?? ''} className="mt-1 block rounded border p-2"><option value="">Semua pegawai</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select></label>
            <label>Filter tahun<input name="periode_tahun" type="number" defaultValue={filters.periode_tahun ?? ''} className="mt-1 block rounded border p-2" /></label>
            <button className="rounded border px-4 py-2">Terapkan</button>
        </form>
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Pegawai</th><th className="p-3">Tahun</th><th className="p-3">Jumlah</th><th className="p-3">Keterangan</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(record => <tr key={record.id} className="border-b"><td className="p-3">{record.pegawai?.nama_lengkap ?? record.no_induk}</td><td className="p-3">{record.periode_tahun}</td><td className="p-3">{rupiah(record.jumlah_thr)}</td><td className="p-3">{record.keterangan}</td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { setEditing(record); setForm({ no_induk: record.no_induk, periode_tahun: String(record.periode_tahun), jumlah_thr: String(record.jumlah_thr), keterangan: record.keterangan ?? '' }); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus data THR ini?') && router.delete(`/thr/${record.id}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="5">Belum ada data THR.</td></tr>}</tbody></table></div>
    </main>;
}
