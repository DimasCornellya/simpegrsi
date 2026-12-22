import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

const rupiah = value => `Rp ${Number(value ?? 0).toLocaleString('id-ID')}`;

export default function Index({
    records, filters, employees, options, amountField, amountLabel, optionLabel,
    optionIdField, optionNameField, optionAmountField, filterField, can, endpoint, idField,
}) {
    const [editing, setEditing] = useState(null);
    const [form, setForm] = useState({ no_induk: '', option: '', amount: '' });
    const [errors, setErrors] = useState({});

    function reset() {
        setEditing(null);
        setForm({ no_induk: filters.no_induk ?? '', option: '', amount: '' });
        setErrors({});
    }

    function change(field, value) {
        setForm(current => {
            const next = { ...current, [field]: value };
            if (field === 'option') {
                const selected = options.find(item => String(item[optionIdField]) === String(value));
                next.amount = selected ? String(selected[optionAmountField] ?? '') : next.amount;
            }
            return next;
        });
    }

    function submit(event) {
        event.preventDefault();
        const data = { no_induk: form.no_induk, [optionIdField]: form.option, [amountField]: form.amount };
        const options_ = { onError: setErrors, onSuccess: reset };
        editing ? router.put(`${endpoint}/${editing[idField]}`, data, options_) : router.post(endpoint, data, options_);
    }

    return <main className="mx-auto max-w-6xl p-6">
        <Head title={optionLabel} />
        <h1 className="mb-5 text-2xl font-bold">Potongan {optionLabel} Pegawai</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 grid gap-3 rounded border p-4 sm:grid-cols-4">
            <label>Pegawai<select className="mt-1 block w-full rounded border p-2" value={form.no_induk} onChange={event => change('no_induk', event.target.value)} required><option value="">Pilih pegawai</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select>{errors.no_induk && <span role="alert">{errors.no_induk}</span>}</label>
            <label>{optionLabel}<select className="mt-1 block w-full rounded border p-2" value={form.option} onChange={event => change('option', event.target.value)} required><option value="">Pilih {optionLabel.toLowerCase()}</option>{options.map(item => <option key={item[optionIdField]} value={item[optionIdField]}>{item[optionNameField]}</option>)}</select>{errors[optionIdField] && <span role="alert">{errors[optionIdField]}</span>}</label>
            <label>{amountLabel} (Rp)<input className="mt-1 block w-full rounded border p-2" type="number" min="0" step="1" value={form.amount} onChange={event => change('amount', event.target.value)} required />{errors[amountField] && <span role="alert">{errors[amountField]}</span>}</label>
            <div className="flex items-end gap-2"><button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>{editing && <button type="button" onClick={reset}>Batal</button>}</div>
        </form>}
        <form className="mb-4 flex flex-wrap items-end gap-3" onSubmit={event => { event.preventDefault(); const data = new FormData(event.currentTarget); router.get(endpoint, { no_induk: data.get('no_induk') || undefined, [filterField]: data.get(filterField) || undefined }, { preserveState: true }); }}>
            <label>Filter pegawai<select name="no_induk" defaultValue={filters.no_induk ?? ''} className="mt-1 block rounded border p-2"><option value="">Semua pegawai</option>{employees.map(employee => <option key={employee.no_induk} value={employee.no_induk}>{employee.nama_lengkap}</option>)}</select></label>
            <label>Filter {optionLabel.toLowerCase()}<select name={filterField} defaultValue={filters[filterField] ?? ''} className="mt-1 block rounded border p-2"><option value="">Semua</option>{options.map(item => <option key={item[optionIdField]} value={item[optionIdField]}>{item[optionNameField]}</option>)}</select></label>
            <button className="rounded border px-4 py-2">Terapkan</button>
        </form>
        <div className="overflow-x-auto rounded border"><table className="w-full text-left"><thead><tr className="border-b"><th className="p-3">Pegawai</th><th className="p-3">{optionLabel}</th><th className="p-3">{amountLabel}</th><th className="p-3">Aksi</th></tr></thead><tbody>{records.map(record => <tr key={record[idField]} className="border-b"><td className="p-3">{record.pegawai_nama ?? record.no_induk}</td><td className="p-3">{record.opsi_nama ?? record[optionIdField]}</td><td className="p-3">{rupiah(record[amountField])}</td><td className="p-3">{can.update && <button className="mr-3" onClick={() => { setEditing(record); setForm({ no_induk: record.no_induk, option: String(record[optionIdField]), amount: String(record[amountField]) }); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm('Hapus data ini?') && router.delete(`${endpoint}/${record[idField]}`)}>Hapus</button>}</td></tr>)}{records.length === 0 && <tr><td className="p-4" colSpan="4">Belum ada data.</td></tr>}</tbody></table></div>
    </main>;
}
