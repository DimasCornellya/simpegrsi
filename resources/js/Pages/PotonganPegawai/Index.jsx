import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;

export default function Index({ records, filters, employees, deductions, can }) {
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState({ no_induk: '', id_potongan: '', jumlah: '' });
    const [errors, setErrors] = useState({});

    function reset() {
        setEditing(null);
        setForm({ no_induk: filters.no_induk ?? '', id_potongan: filters.id_potongan ?? '', jumlah: '' });
        setErrors({});
    }

    function change(field, value) {
        setForm(current => {
            const next = { ...current, [field]: value };
            if (field === 'id_potongan') {
                const selected = deductions.find(item => String(item.id_potongan) === String(value));
                next.jumlah = selected ? String(selected.default_jumlah) : next.jumlah;
            }
            return next;
        });
    }

    function submit(event) {
        event.preventDefault();
        const data = { no_induk: form.no_induk, id_potongan: form.id_potongan, jumlah: form.jumlah };
        const options = { onError: setErrors, onSuccess: reset };
        editing
            ? router.put(`/master-data/potongan-pegawai/${editing.id_potongan_pegawai}`, data, options)
            : router.post('/master-data/potongan-pegawai', data, options);
    }

    return <main className="mx-auto max-w-6xl p-6">
        <Head title="Potongan Gaji Pegawai" />
        <h1 className="mb-5 text-2xl font-bold">Potongan Gaji Pegawai</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 sm:grid-cols-4">
            <label>Pegawai<select className="mt-1 block w-full rounded border p-2" value={form.no_induk} onChange={event => change('no_induk', event.target.value)} required><option value="">Pilih pegawai</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select>{errors.no_induk && <span role="alert">{errors.no_induk}</span>}</label>
            <label>Potongan<select className="mt-1 block w-full rounded border p-2" value={form.id_potongan} onChange={event => change('id_potongan', event.target.value)} required><option value="">Pilih potongan</option>{deductions.map(item => <option key={item.id_potongan} value={item.id_potongan}>{item.nama_potongan}</option>)}</select>{errors.id_potongan && <span role="alert">{errors.id_potongan}</span>}</label>
            <label>Jumlah (Rp)<input className="mt-1 block w-full rounded border p-2" type="number" min="0" step="1" value={form.jumlah} onChange={event => change('jumlah', event.target.value)} required />{errors.jumlah && <span role="alert">{errors.jumlah}</span>}</label>
            <div className="flex items-end gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={reset}>Batal</button>}</div>
        </form>}
        <form className="mb-4 flex flex-wrap items-end gap-3" onSubmit={event => { event.preventDefault(); const data = new FormData(event.currentTarget); router.get('/master-data/potongan-pegawai', { no_induk: data.get('no_induk') || undefined, id_potongan: data.get('id_potongan') || undefined }, { preserveState: true }); }}>
            <label>Filter pegawai<select name="no_induk" defaultValue={filters.no_induk} className="mt-1 block rounded border p-2"><option value="">Semua pegawai</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select></label>
            <label>Filter potongan<select name="id_potongan" defaultValue={filters.id_potongan} className="mt-1 block rounded border p-2"><option value="">Semua potongan</option>{deductions.map(item => <option key={item.id_potongan} value={item.id_potongan}>{item.nama_potongan}</option>)}</select></label>
            <button className="rounded border px-4 py-2">Terapkan</button>
        </form>
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Pegawai</th><th className="p-3">Potongan</th><th className="p-3">Jumlah</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(record => <tr key={record.id_potongan_pegawai} className="border-b"><td className="p-3">{record.pegawai?.nama_lengkap ?? record.no_induk}</td><td className="p-3">{record.potongan?.nama_potongan ?? record.id_potongan}</td><td className="p-3">{rupiah(record.jumlah)}</td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { setEditing(record); setForm({ no_induk: record.no_induk, id_potongan: String(record.id_potongan), jumlah: String(record.jumlah) }); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus potongan pegawai ini?') && router.delete(`/master-data/potongan-pegawai/${record.id_potongan_pegawai}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="4">Belum ada potongan pegawai.</td></tr>}</tbody></table></div>
    </main>;
}
