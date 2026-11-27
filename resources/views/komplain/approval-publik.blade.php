<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Approval Komplain Vendor - {{ $komplain->KodeKomplain }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            color: #0f172a;
            background: #f2f4f7;
            margin: 0;
            padding: 20px 12px 40px;
            line-height: 1.5;
        }
        .sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #fff;
            padding: 28px 32px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-bottom: 2px solid #d21f26;
            padding-bottom: 12px;
            margin-bottom: 18px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .header img { width: 180px; height: auto; }
        .doc-meta { text-align: right; }
        .doc-code { font-size: 16px; font-weight: bold; color: #0f172a; }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 4px;
        }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-wait { background: #fef9c3; color: #854d0e; }
        .sec-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #1e293b;
            background: #f1f5f9;
            border-left: 4px solid #d21f26;
            padding: 6px 10px;
            margin: 18px 0 10px;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 14px;
        }
        table.kv { width: 100%; border-collapse: collapse; font-size: 13px; }
        table.kv td { padding: 4px 0; vertical-align: top; }
        table.kv td.k { width: 135px; color: #475569; }
        table.kv td.v { color: #0f172a; font-weight: 500; }
        .box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 13.5px;
        }
        .check-list { display: flex; flex-wrap: wrap; gap: 6px; }
        .chip {
            font-size: 12.5px;
            padding: 4px 9px;
            border-radius: 4px;
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #166534;
            font-weight: 600;
        }
        .files { display: flex; flex-wrap: wrap; gap: 10px; }
        .file-item {
            display: block;
            width: 145px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 6px;
            text-decoration: none;
            color: #0f172a;
            background: #fff;
            font-size: 12px;
        }
        .file-item img {
            width: 100%;
            height: 92px;
            object-fit: cover;
            border-radius: 4px;
            display: block;
            margin-bottom: 5px;
        }
        .file-name { word-break: break-word; font-weight: 600; }
        .timeline { width: 100%; border-collapse: collapse; font-size: 13px; }
        .timeline th, .timeline td {
            border: 1px solid #e2e8f0;
            padding: 7px 9px;
            text-align: left;
        }
        .timeline th { background: #f8fafc; font-size: 12px; color: #475569; }
        .alert {
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 13.5px;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-warn { background: #fef9c3; color: #854d0e; border: 1px solid #fef08a; }
        .form-card {
            margin-top: 20px;
            border: 1px solid #cbd5e1;
            border-top: 3px solid #d21f26;
            border-radius: 6px;
            padding: 16px 18px;
            background: #fff;
        }
        .form-group { margin-bottom: 12px; }
        label.lbl { display: block; font-weight: bold; font-size: 13px; margin-bottom: 5px; color: #1e293b; }
        textarea, input[type="text"], select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-family: inherit;
            font-size: 13.5px;
        }
        .cb-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 6px; }
        .cb-item { display: flex; align-items: center; gap: 6px; font-size: 13px; }
        .btn-approve {
            background: #d21f26;
            color: #fff;
            border: none;
            padding: 11px 22px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-approve:hover { background: #b91c1c; }
        @media (max-width: 600px) {
            .sheet { padding: 18px 16px; }
            .doc-meta { text-align: left; }
        }
    </style>
</head>

<body>
    <div class="sheet">
        <div class="header">
            <img src="{{ asset('assets/img/logo/logoawalbros.png') }}" alt="RS Awal Bros">
            <div class="doc-meta">
                <div style="font-size:11px;color:#64748b;text-transform:uppercase;">Nomor Dokumen</div>
                <div class="doc-code">{{ $komplain->KodeKomplain }}</div>
                <span class="badge {{ $komplain->Status === 'Selesai' ? 'badge-ok' : 'badge-wait' }}">
                    {{ $komplain->Status }}
                </span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $err)
                    <div>&bull; {{ $err }}</div>
                @endforeach
            </div>
        @endif

        <div class="grid-2">
            <div>
                <div class="sec-title">A. Identitas Pelapor</div>
                <table class="kv">
                    <tr><td class="k">Rumah Sakit</td><td class="v">{{ $komplain->NamaRS }}</td></tr>
                    <tr><td class="k">Tanggal</td><td class="v">{{ \Carbon\Carbon::parse($komplain->Tanggal)->format('d/m/Y') }}</td></tr>
                    <tr><td class="k">Nama Pelapor</td><td class="v">{{ $komplain->NamaPelapor }}</td></tr>
                    <tr><td class="k">Jabatan</td><td class="v">{{ $komplain->Jabatan }}</td></tr>
                    <tr><td class="k">Unit Kerja</td><td class="v">{{ $komplain->UnitKerja }}</td></tr>
                </table>
            </div>
            <div>
                <div class="sec-title">B. Data BMHP</div>
                <table class="kv">
                    <tr><td class="k">Nama Barang</td><td class="v">{{ $komplain->NamaBarang }}</td></tr>
                    <tr><td class="k">Jenis/Kategori</td><td class="v">{{ $komplain->JenisKategori }}</td></tr>
                    <tr><td class="k">Merk</td><td class="v">{{ $komplain->Merk }}</td></tr>
                    <tr><td class="k">Distributor</td><td class="v">{{ $komplain->Distributor }}</td></tr>
                </table>
            </div>
        </div>

        <div class="sec-title">C. Parameter Evaluasi</div>
        <div class="check-list">
            @foreach ($parameterEvaluasi as $item)
                @if (in_array($item, $komplain->ParameterEvaluasi ?? [], true))
                    <span class="chip">
                        &#10003; {{ $item }}@if ($item === 'Lainnya' && $komplain->ParameterLainnya): {{ $komplain->ParameterLainnya }}@endif
                    </span>
                @endif
            @endforeach
        </div>

        <div class="sec-title">D. Deskripsi Evaluasi</div>
        <div class="box">
            @php $uraian = $komplain->UraianSingkat ?? ''; @endphp
            {!! str_contains($uraian, '<') ? $uraian : nl2br(e($uraian)) !!}
        </div>

        <div class="sec-title">Data Pendukung</div>
        @if (!empty($komplain->Lampiran))
            <div class="files">
                @foreach ($komplain->Lampiran as $file)
                    @php
                        $url = asset('storage/' . $file['path']);
                        $ext = strtolower(pathinfo($file['nama'] ?? '', PATHINFO_EXTENSION));
                        $isImg = str_starts_with($file['tipe'] ?? '', 'image/')
                            || in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
                    @endphp
                    <a href="{{ $url }}" target="_blank" rel="noopener" class="file-item">
                        @if ($isImg)
                            <img src="{{ $url }}" alt="{{ $file['nama'] }}">
                        @else
                            <div style="height:92px;display:flex;align-items:center;justify-content:center;background:#f8fafc;border-radius:4px;margin-bottom:5px;font-weight:bold;color:#d21f26;">
                                {{ strtoupper($ext ?: 'FILE') }}
                            </div>
                        @endif
                        <div class="file-name">{{ $file['nama'] }}</div>
                    </a>
                @endforeach
            </div>
        @else
            <div style="color:#64748b;font-style:italic;font-size:13px;">Tidak ada berkas pendukung.</div>
        @endif

        @if (!empty($komplain->LangkahAwal))
            <div class="sec-title">Tindak Lanjut Logistik Umum</div>
            <div class="check-list">
                @foreach ($komplain->LangkahAwal as $la)
                    <span class="chip">
                        &#10003; {{ $la }}@if ($la === 'Lainnya' && $komplain->LangkahAwalLainnya): {{ $komplain->LangkahAwalLainnya }}@endif
                    </span>
                @endforeach
            </div>
        @endif

        @if (!empty($komplain->TindakanCcp) || !empty($komplain->KeteranganCcp))
            <div class="sec-title">Hasil Temuan &amp; Tindakan Tim CCP</div>
            @if (!empty($komplain->TindakanCcp))
                <div class="check-list" style="margin-bottom:8px;">
                    @foreach ($komplain->TindakanCcp as $tc)
                        <span class="chip">
                            &#10003; {{ $tc }}@if ($tc === 'Lainnya' && $komplain->TindakanCcpLainnya): {{ $komplain->TindakanCcpLainnya }}@endif
                        </span>
                    @endforeach
                </div>
            @endif
            @if (!empty($komplain->KeteranganCcp))
                <div class="box">
                    {!! str_contains($komplain->KeteranganCcp, '<') ? $komplain->KeteranganCcp : nl2br(e($komplain->KeteranganCcp)) !!}
                </div>
            @endif
        @endif

        <div class="sec-title">Daftar Persetujuan</div>
        <table class="timeline">
            <thead>
                <tr>
                    <th width="50">Urutan</th>
                    <th>Jabatan</th>
                    <th>Nama</th>
                    <th width="100">Status</th>
                    <th width="130">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarApproval as $row)
                    <tr>
                        <td>#{{ $row->Urutan }}</td>
                        <td>{{ $row->NamaJabatan ?? ($row->getJabatan->Nama ?? '-') }}</td>
                        <td>{{ $row->Nama ?? ($row->getUser->name ?? '-') }}</td>
                        <td>
                            <span class="badge {{ $row->Status === 'Approved' ? 'badge-ok' : 'badge-wait' }}" style="margin-top:0;">
                                {{ $row->Status }}
                            </span>
                        </td>
                        <td>{{ $row->TanggalApprove ? \Carbon\Carbon::parse($row->TanggalApprove)->format('d/m/Y H:i') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="form-card">
            <div style="font-weight:bold;font-size:15px;margin-bottom:8px;">
                Persetujuan Tahap #{{ $approval->Urutan }} &mdash; {{ $approval->NamaJabatan ?? ($approval->getJabatan->Nama ?? 'Approver') }}
            </div>

            @if ($approval->Status === 'Approved')
                <div class="alert alert-success" style="margin-bottom:0;">
                    Dokumen ini telah disetujui oleh <strong>{{ $approval->Nama ?? 'Approver' }}</strong>
                    pada {{ $approval->TanggalApprove ? \Carbon\Carbon::parse($approval->TanggalApprove)->format('d/m/Y H:i') : '-' }}.
                    @if ($approval->Catatan)
                        <div style="margin-top:6px;">Catatan: {{ $approval->Catatan }}</div>
                    @endif
                </div>
            @elseif ($menungguSebelumnya)
                <div class="alert alert-warn" style="margin-bottom:0;">
                    Persetujuan belum dapat dilakukan karena tahap sebelumnya masih menunggu persetujuan.
                </div>
            @else
                <form method="POST" action="{{ route('komplain.approval-publik.proses', $approval->ApprovalToken) }}"
                    @if ($isCcp) enctype="multipart/form-data" @endif>
                    @csrf

                    @if ($isLogum)
                        <div class="form-group">
                            <label class="lbl">Langkah Awal Logistik Umum <span style="color:#d21f26;">*</span></label>
                            <div class="cb-row">
                                @foreach ($langkahAwalList as $la)
                                    <label class="cb-item">
                                        <input type="checkbox" name="LangkahAwal[]" value="{{ $la }}"
                                            {{ in_array($la, (array) old('LangkahAwal', $komplain->LangkahAwal ?? []), true) ? 'checked' : '' }}>
                                        <span>{{ $la }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="lbl">Keterangan Lainnya (jika memilih Lainnya)</label>
                            <input type="text" name="LangkahAwalLainnya" value="{{ old('LangkahAwalLainnya', $komplain->LangkahAwalLainnya) }}">
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label class="lbl">Kadiv Lanjutan (opsional)</label>
                                <select name="KadivLanjutanId">
                                    <option value="">-- Gunakan Default Master --</option>
                                    @foreach ($approverList as $usr)
                                        <option value="{{ $usr->id }}" {{ old('KadivLanjutanId') == $usr->id ? 'selected' : '' }}>
                                            {{ $usr->name }} ({{ $usr->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="lbl">GH Lanjutan (opsional)</label>
                                <select name="GhLanjutanId">
                                    <option value="">-- Gunakan Default Master --</option>
                                    @foreach ($approverList as $usr)
                                        <option value="{{ $usr->id }}" {{ old('GhLanjutanId') == $usr->id ? 'selected' : '' }}>
                                            {{ $usr->name }} ({{ $usr->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif

                    @if ($isCcp)
                        <div class="form-group">
                            <label class="lbl">Tindakan / Rekomendasi CCP <span style="color:#d21f26;">*</span></label>
                            <div class="cb-row">
                                @foreach ($tindakanCcpList as $tc)
                                    <label class="cb-item">
                                        <input type="checkbox" name="TindakanCcp[]" value="{{ $tc }}"
                                            {{ in_array($tc, (array) old('TindakanCcp', $komplain->TindakanCcp ?? []), true) ? 'checked' : '' }}>
                                        <span>{{ $tc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="lbl">Keterangan Tindakan Lainnya (jika memilih Lainnya)</label>
                            <input type="text" name="TindakanCcpLainnya" value="{{ old('TindakanCcpLainnya', $komplain->TindakanCcpLainnya) }}">
                        </div>
                        <div class="form-group">
                            <label class="lbl">Keterangan / Analisa Investigasi</label>
                            <textarea name="KeteranganCcp" rows="3">{{ old('KeteranganCcp', $komplain->KeteranganCcp) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="lbl">Berkas / Bukti Investigasi (opsional)</label>
                            <input type="file" name="LampiranCcp[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx">
                        </div>
                    @endif

                    <div class="form-group">
                        <label class="lbl">Catatan Persetujuan (opsional)</label>
                        <textarea name="Catatan" rows="2" placeholder="Tambahkan catatan bila diperlukan...">{{ old('Catatan') }}</textarea>
                    </div>

                    <button type="submit" class="btn-approve"
                        onclick="return confirm('Yakin menyetujui dokumen komplain ini?')">
                        Setujui Dokumen
                    </button>
                </form>
            @endif
        </div>
    </div>
</body>

</html>
