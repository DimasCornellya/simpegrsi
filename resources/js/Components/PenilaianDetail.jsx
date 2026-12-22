export default function PenilaianDetail({ kategori, totalSkorAkhir, catatanSanggahan, catatanLabel }) {
    return (
        <div className="space-y-4">
            {kategori.map(group => (
                <div key={group.kategori} className="rounded border p-3">
                    <h3 className="mb-2 font-medium">{group.kategori} ({group.bobot}%)</h3>
                    <table className="w-full text-left text-sm">
                        <thead>
                            <tr className="border-b">
                                <th className="p-2">Sasaran Kinerja</th>
                                <th className="p-2">Sumber Data</th>
                                <th className="p-2">Capaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            {group.items.map(item => (
                                <tr key={item.nama_item} className="border-b">
                                    <td className="p-2">{item.nama_item}</td>
                                    <td className="p-2">{item.sumber_data}</td>
                                    <td className="p-2">{item.capaian}%</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                    <div className="mt-2 flex gap-8 text-sm">
                        <span>Rata-rata Capaian Kinerja: <strong>{Number(group.rata_rata).toFixed(2)}%</strong></span>
                        <span>Jumlah Nilai Berdasarkan Bobot: <strong>{Number(group.jumlah_nilai).toFixed(2)}%</strong></span>
                    </div>
                </div>
            ))}
            <div className="rounded border p-3 text-sm">
                <div className="font-medium">JUMLAH NILAI KINERJA (TOTAL): {Number(totalSkorAkhir ?? 0).toFixed(2)}%</div>
                <div className="mt-1">{catatanLabel ?? 'Sanggahan'}: {catatanSanggahan || '-'}</div>
            </div>
        </div>
    );
}
