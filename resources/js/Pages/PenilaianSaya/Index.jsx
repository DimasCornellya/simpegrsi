import { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import PenilaianDetail from '../../Components/PenilaianDetail';

const statusColor = {
    Draft: 'bg-gray-200 text-gray-800',
    'Menunggu Sanggahan': 'bg-amber-100 text-amber-800',
    Selesai: 'bg-green-100 text-green-800',
};

export default function Index({ records, can }) {
    const [selected, setSelected] = useState(null);
    const [sanggahTarget, setSanggahTarget] = useState(null);
    const [catatan, setCatatan] = useState('');
    const [errors, setErrors] = useState({});

    function submitSanggah(event) {
        event.preventDefault();
        router.put(`/penilaian-saya/${sanggahTarget.id}/sanggah`, { catatan_sanggahan: catatan }, {
            onError: setErrors,
            onSuccess: () => { setSanggahTarget(null); setCatatan(''); setErrors({}); },
        });
    }

    return (
        <>
            <Head title="Riwayat Penilaian Kinerja" />
            <div className="p-6">
                <h1 className="mb-4 text-xl font-semibold">Riwayat Penilaian Kinerja</h1>
                <div className="overflow-x-auto rounded border">
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b">
                                <th className="p-3">Periode</th>
                                <th className="p-3">Dinilai oleh</th>
                                <th className="p-3">Skor Akhir</th>
                                <th className="p-3">Status</th>
                                <th className="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {records.map(record => (
                                <tr key={record.id} className="border-b">
                                    <td className="p-3">{record.periode}</td>
                                    <td className="p-3">{record.penilai ?? '-'}</td>
                                    <td className="p-3">{record.total_skor_akhir ?? '-'}</td>
                                    <td className="p-3"><span className={`rounded px-2 py-0.5 text-xs ${statusColor[record.status] ?? ''}`}>{record.status}</span></td>
                                    <td className="p-3 space-x-3">
                                        <button type="button" onClick={() => setSelected(selected === record.id ? null : record.id)}>Lihat Detail</button>
                                        {record.status === 'Selesai' && <a href={`/penilaian/${record.id}/print`} target="_blank" rel="noreferrer">Cetak</a>}
                                        {record.status === 'Menunggu Sanggahan' && (
                                            <button type="button" onClick={() => { setSanggahTarget(record); setCatatan(record.catatan_sanggahan ?? ''); }}>Ajukan Sanggahan</button>
                                        )}
                                    </td>
                                </tr>
                            ))}
                            {records.length === 0 && <tr><td className="p-4" colSpan="5">Belum ada penilaian kinerja.</td></tr>}
                        </tbody>
                    </table>
                </div>

                {selected && (() => {
                    const record = records.find(item => item.id === selected);
                    return (
                        <div className="mt-4 rounded border p-3">
                            <PenilaianDetail kategori={record.kategori} totalSkorAkhir={record.total_skor_akhir} catatanSanggahan={record.catatan_sanggahan} catatanLabel="Sanggahan Anda" />
                        </div>
                    );
                })()}

                {sanggahTarget && (
                    <form onSubmit={submitSanggah} className="mt-4 rounded border p-3">
                        <label className="block text-sm font-medium">Tuliskan Sanggahan atau Tanggapan Anda
                            <textarea className="mt-1 block w-full rounded border p-2" rows="4" value={catatan} onChange={e => setCatatan(e.target.value)} required />
                        </label>
                        {errors.catatan_sanggahan && <p role="alert" className="text-sm text-red-600">{errors.catatan_sanggahan}</p>}
                        <div className="mt-2 flex gap-2">
                            <button className="rounded bg-amber-600 px-3 py-1 text-white">Kirim Sanggahan</button>
                            <button type="button" onClick={() => setSanggahTarget(null)}>Batal</button>
                        </div>
                    </form>
                )}
            </div>
        </>
    );
}
