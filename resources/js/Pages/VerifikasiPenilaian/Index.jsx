import { useState } from 'react';
import { Head, router } from '@inertiajs/react';
import PenilaianDetail from '../../Components/PenilaianDetail';

export default function Index({ records }) {
    const [selected, setSelected] = useState(null);

    function verify(record) {
        if (!window.confirm('Verifikasi penilaian? Setelah diverifikasi, QR code akan dibuat dan tindakan ini tidak dapat dibatalkan.')) return;
        router.put(`/verifikasi-penilaian/${record.id}`, {}, { preserveScroll: true });
    }

    return (
        <>
            <Head title="Verifikasi Penilaian Kinerja" />
            <div className="p-6">
                <h1 className="mb-4 text-xl font-semibold">Verifikasi Penilaian Kinerja</h1>
                <div className="overflow-x-auto rounded border">
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b">
                                <th className="p-3">Nama Pegawai</th>
                                <th className="p-3">Nama Penilai</th>
                                <th className="p-3">Periode</th>
                                <th className="p-3">Skor Akhir</th>
                                <th className="p-3">Status Verifikasi</th>
                                <th className="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {records.map(record => (
                                <tr key={record.id} className="border-b">
                                    <td className="p-3">{record.pegawai ?? '-'}</td>
                                    <td className="p-3">{record.penilai ?? '-'}</td>
                                    <td className="p-3">{record.periode}</td>
                                    <td className="p-3">{record.total_skor_akhir ?? '-'}</td>
                                    <td className="p-3">{record.verified_at ? 'Terverifikasi' : 'Belum Diverifikasi'}</td>
                                    <td className="p-3 space-x-3">
                                        <button type="button" onClick={() => setSelected(selected === record.id ? null : record.id)}>Lihat Detail</button>
                                        {!record.verified_at && <button type="button" onClick={() => verify(record)}>Verifikasi</button>}
                                        <a href={`/penilaian/${record.id}/print`} target="_blank" rel="noreferrer">Cetak</a>
                                    </td>
                                </tr>
                            ))}
                            {records.length === 0 && <tr><td className="p-4" colSpan="6">Tidak ada penilaian yang menunggu verifikasi.</td></tr>}
                        </tbody>
                    </table>
                </div>

                {selected && (() => {
                    const record = records.find(item => item.id === selected);
                    return (
                        <div className="mt-4 rounded border p-3">
                            <PenilaianDetail kategori={record.kategori} totalSkorAkhir={record.total_skor_akhir} catatanSanggahan={record.catatan_sanggahan} catatanLabel="Sanggahan Pegawai" />
                        </div>
                    );
                })()}
            </div>
        </>
    );
}
