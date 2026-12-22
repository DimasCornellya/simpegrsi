import { useState } from 'react';
import { Head, router } from '@inertiajs/react';

export default function Index({ lookup, label, field, idField, amountField, amountLabel, records, can }) {
    const [name, setName] = useState('');
    const [amount, setAmount] = useState('');
    const [editing, setEditing] = useState(null);
    const [errors, setErrors] = useState({});
    function reset() {
        setName('');
        setAmount('');
        setEditing(null);
        setErrors({});
    }
    function submit(event) {
        event.preventDefault();
        const data = amountField ? { [field]: name, [amountField]: amount } : { [field]: name };
        const options = { onError: setErrors, onSuccess: reset };
        editing ? router.put(`/master-data/${lookup}/${editing[idField]}`, data, options) : router.post(`/master-data/${lookup}`, data, options);
    }
    return <main className="mx-auto max-w-3xl p-8">
        <Head title={`Data ${label}`} /><h1 className="mb-6 text-2xl font-bold">Data {label}</h1>
        {(can.create || (editing && can.update)) && <form onSubmit={submit} className="mb-6 flex flex-wrap gap-2">
            <label className="sr-only" htmlFor="lookup-name">Nama {label.toLowerCase()}</label><input id="lookup-name" className="rounded border p-2" value={name} onChange={e => setName(e.target.value)} required maxLength="255" />
            {amountField && <><label className="sr-only" htmlFor="lookup-amount">{amountLabel}</label><input id="lookup-amount" className="rounded border p-2" type="number" min="0" step="1" placeholder={amountLabel} value={amount} onChange={e => setAmount(e.target.value)} required /></>}
            <button className="rounded bg-blue-700 px-4 py-2 text-white">{editing ? 'Simpan' : 'Tambah'}</button>
            {editing && <button type="button" onClick={reset}>Batal</button>}{errors[field] && <p role="alert">{errors[field]}</p>}{amountField && errors[amountField] && <p role="alert">{errors[amountField]}</p>}
        </form>}
        <ul className="divide-y rounded border">{records.map(record => <li key={record[idField]} className="flex items-center justify-between p-3"><span>{record[field]}{amountField && <span className="ml-3 text-gray-600">{Number(record[amountField] ?? 0).toLocaleString('id-ID')}</span>}</span><span className="flex gap-3">
            {can.update && <button onClick={() => { setEditing(record); setName(record[field]); setAmount(amountField ? String(record[amountField] ?? '') : ''); }}>Ubah</button>}{can.delete && <button onClick={() => window.confirm(`Hapus data ${label.toLowerCase()} ini?`) && router.delete(`/master-data/${lookup}/${record[idField]}`)}>Hapus</button>}
        </span></li>)}{records.length === 0 && <li className="p-3">Belum ada data {label.toLowerCase()}.</li>}</ul>
    </main>;
}
