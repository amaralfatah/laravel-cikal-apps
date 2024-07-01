<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Budget Request {{ $query->budget_no }}</title>

</head>

<body>
    <div class="header">
        <div class="title-container">
            <div class="title">
                <h4>Permintaan Anggaran</h4>

            </div>
            <div class="img" style="display: flex;">
                <img src="default.png" alt="">
                <h2>CIKAL</h2>
            </div>
        </div>
        <div class="additional-info" style="display: flex">
            <div class="satu">
                <label for="">NO. ANGGARAN:<p>{{ $query->budget_no }}</p></label>
                <label for="">LOKASI:<p>{{ $query->businessSite->name }}</p></label>
                <label for="">TANGGAL: <p>{{ $query->created_at }}</p></label>

            </div>

            <div class="dua">
                <label for="">FUNCTION (sebutkan):<p></p></label>
                <label for="">{{ $query->category->name }}:<p>{{ $query->expenseCategory->name }}</p></label>

            </div>

            <div class="tiga">
                <label for="">JENIS PERMINTAN ANGGARAN:<p></p></label>
                <p>{{ $query->budget_type }}:</p>
            </div>
        </div>
    </div>
    </div>

    <table>
        <thead>

            <tr>
                <th>No.</th>
                <th>BUSINESS UNIT</th>
                <th>BUDGET ACCOUNT</th>
                <th>FUNCTION (sebutkan)</th>
                <th>DESCRIPTION</th>
                <th>INVOICE/RECEIPTS/BILLS/TICKET NO.</th>
                <th>UNIT</th>
                <th>HARGA/UNIT</th>
                <th>NILAI ANGGARAN</th>
                <th>
                    REMAINING BUDGET*
                    <h6>*Diisi oleh Budget Owner atau yg telah ditunjuk</h6>
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dataTable as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['unit_name'] . ' (' . (blank($item['split_units'] ?? []) ? '' : 'Split bill') . ')' }}
                    </td>
                    <td>{{ $item['coa_name'] . ' - ' . $item['coa_sub_name'] }}</td>
                    <td>{{ $item['category_name'] . ' - ' . $item['expense_name'] }}</td>

                    <td>{{ $item['desc'] }}</td>
                    <td></td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ $item['amount'] }}</td>
                    <td>{{ $item['final_amount'] }}</td>
                    <td></td>
                </tr>
                @foreach ($item['split_units'] ?? [] as $item)
                    <tr>
                        <td style="border-right: 0px"> </td>
                        <td style="border-left: 0px">&nbsp &nbsp - {{ $item['unit_name'] }}</td>
                        <td>{{ $item['coa_name'] . ' - ' . $item['coa_sub_name'] }}</td>
                        <td>{{ $item['category_name'] . ' - ' . $item['expense_name'] }}</td>

                        <td>{{ $item['desc'] }}</td>
                        <td></td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ $item['amount'] ?? '-' }}</td>
                        <td>{{ $item['final_amount'] }}</td>
                        <td></td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5"></td>
                <td colspan="3" style="text-align: right">
                    TOTAL PERMINTAAAN ANGGARAN:
                </td>
                <td>{{ $query->amount }}</td>
            </tr>
        </tfoot>
    </table>
    <div class="total"></div>

    <div class="kotak">
        <h6>Total Pembayaran (setelah dipotong pajak):</h6>
        <div id="total_pembayaran" class="kotak-cek" style="height: 30px; width: 100px" readonly></div>
        <h6>**Diisi Oleh FTA</h6>
        <br />
    </div>

    <div class="mb-3">
        <textarea placeholder="Note" class="kotak-cek" style="width: 100%;
        height: 72px;"
            id="exampleFormControlTextarea1" rows="3"></textarea>
    </div>

    <div class="page-break"></div>

    <div class="additional-info" style="display: flex; border: 1px solid black;">
        <div class="satu">
            <label for="">DIAJUKAN OLEH:
                <p>{{ $query->createdBy->first_name . ' ' . $query->createdBy->last_name }}</p>
            </label>
            <label for="">TANGGAL:
                <p>1/18/2024</p>
            </label>
            <div class="kotak-cek" style="width: 50%;height: 60px;" readonly></div>
            <label for="">KETERANGAN SISTEM PEMBAYARAN: </label>
            <div class="kotak2">
                <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                <h6>CASH MELALUI KASIR (Maks. Rp 1,000,000)</h6>
            </div>
            <div class="kotak2">
                <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                <h6>CORPORATE CC</h6>
            </div>

            <div class="kotak2">
                <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                <h6>TRANSFER</h6>
            </div>
        </div>

        <div class="dua">
            <label for="">DIAJUKAN OLEH:
                <p>{{ $query->createdBy->first_name . ' ' . $query->createdBy->last_name }}</p>
            </label>
            <label for="">TANGGAL:
                <p>1/18/2024</p>
            </label>
            <div class="kotak-cek" style="width: 50%;height: 60px;" readonly></div>
            <h6>*Disetujui oleh Budget Owner atau yg telah ditunjuk
            </h6>

            <label for="">MENGETAHUI,</label>
            <div class="kotak-cek" style="width: 50%;height: 60px;" readonly></div>
            <h6>(Optional)

            </h6>
            <label for="">
                DITERIMA OLEH :
                <p></p>
            </label>
            <label for="">
                PARAF & TANGGAL
                <p></p>
            </label>

            <label for="">
                NO KARTU CCC:
                <p></p>
                <p></p>
            </label>
            <label for="">
                NAMA VENDOR **:
                <p>Manis Kartomo</p>
                <p></p>
            </label>
            <label for="">
                NAMA BANK:
                <p>Bank Rakyat Indonesia</p>
                <p></p>
            </label>
            <label for="">
                NAMA REKENING :
                <p>Manis Kartomo</p>
                <p></p>
            </label>
            <label for="">
                NO. REKENING :
                <p>50101000282539</p>
                <p></p>
            </label>
        </div>

        <div class="tiga">
            <label for="">CHECKLIST DOCUMENTS: </label>
            <div class="kotak2">
                <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                <h6>Submit form permintaan anggaran</h6>
            </div>

            <div class="kotak2">
                <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                <h6>
                    Supporting document ASLI - bukan copy/scan (pilih satu/lebih) :
                </h6>
            </div>

            <div class="" style="margin-left: 40px;">
                <div class="kotak2">
                    <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                    <h6>Invoice dari vendor</h6>
                </div>
                <div class="kotak2">
                    <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                    <h6>Faktur Pajak, jika ada tagihan PPN</h6>
                </div>
                <div class="kotak2">
                    <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                    <h6>Bills/Kwitansi (pembelian barang, makan, dll)
                    </h6>
                </div>
                <div class="kotak2">
                    <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                    <h6>Ticket (pesawat, kereta, travel, dll)
                    </h6>
                </div>
            </div>

            <div class="kotak2">
                <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                <h6>Lain-lain, sebutkan :<p></p>
                </h6>
            </div>
            <div class="kotak2">
                <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                <h6>Khusus Advance :
                    <p></p>
                </h6>
            </div>

            <div style="margin-left: 40px;">
                <div class="kotak2">
                    <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                    <h6>Rincian alokasi & cost penggunaan advance
                        <p></p>
                    </h6>
                </div>
                <div class="kotak2">
                    <div class="kotak-cek" style="height: 30px; width: 30px"></div>
                    <h6>Apakah ada outstanding advance (> 1 bulan)?

                        <p></p>
                    </h6>
                </div>
                <h6 for="">Sebutkan No Anggaran :</h6> <label for=""></label>
            </div>



        </div>
    </div>



    </div>


    </div>
    <div class="kotak2">
        <div class="kotak-cek0" style="height: 180px; width: 100%;border: 1px solid black;">
            <div class="additional-info" style="display: flex;width: 100%;">
                <div class="satu">
                    <label for="">PEMOTONGAN PAJAK </label>
                    <table>
                        <thead>
                            <tr>
                                <th>Jenis Pajak</th>
                                <th>Tarif %</th>
                                <th>Jumlah (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="dua">
                    <p>DIPERIKSA OLEH BAG. KEUANGAN</p>
                    <label for="">TANGGAL:<p></p></label>
                    <label for="">PARAF<p>
                        <div class="kotak-cek" style="width: 50%;height: 60px;" readonly></div>
                        </p>
                    </label>

                </div>

                <div class="tiga">
                    <p>STANDARD (10 WORKDAYS)</p>
                    <label for="">TGL PROSES DI KEUANGAN:<p></p></label>
                    <label for="">TGL PENCAIRAN DANA**:<p></p></label>

                </div>
            </div>
        </div>
    </div>
    <h6 style="display: flex; justify-content: space-between;margin-top: 12%;">***Disarankan untuk men-scan semua
        dokumen dan supporting nya dalam satu file sebelum disubmit ke FTA
        <label for="">Update:<p></p></label>
    </h6>

</body>

</html>
<script>
    window.onload = function() {
        window.print();
    };

    function formatNumber(number) {
        return new Intl.NumberFormat("id-ID", {
            style: "currency",
            currency: "IDR"
        }).format(number);
    }
</script>
<style>
    @page {
        size: A4;
        /* size: Legal; */
        /* size: landscape; */
        margin: 20px;
        font-size: 9px;
    }

    @media print {

        html,
        body {
            width: 210mm;
            height: 297mm;
            /* width: 297mm;
            height: 210mm; */
            font-size: 9px;
        }

        table tr td,
        table tr th {
            page-break-after: auto !important;
            page-break-inside: avoid !important;
        }

        .page-break {
            page-break-before: always;
        }

        /* ... the rest of the rules ... */
    }

    * {
        padding: 5px;
        font-family: "Francisco Display Pro", sans-serif;
    }

    p {
        margin-top: -5px;
    }

    .kotak {
        margin-left: 50%;
        margin-top: 10px;
        margin-bottom: 10px;
        display: flex;
        gap: 1rem;
    }

    .satu,
    .dua,
    .tiga {
        width: 40%;
        display: flex;
        flex-direction: column;
    }

    label {
        display: flex;
        gap: 1rem;
        height: 26px;
    }

    .kotak2 {
        display: flex;
        gap: 1rem;
        height: 40px;
    }

    table {
        margin-top: 20px;
        border-collapse: collapse;
        width: 100%;
    }

    .form-control {
        display: flex;
    }

    th,
    td {
        border: 1px solid black;
        padding: 8px;
        text-align: left;
    }

    th {
        background-color: #ddd;
        font-weight: bold;
    }

    tfoot {
        font-weight: bold;
        font-size: 14px;
    }

    img {
        width: 60px;
        height: 60px;
    }

    .img {
        width: 0%;
        margin-top: -96px;
        margin-left: 82%;
    }

    .kotak-cek {
        padding: 0px;
        margin-top: 21px;
        border: 1px solid black;
    }



    .title {
        max-width: 80%;
        margin-bottom: 20px;
        border: 1px solid black;
        padding: 0px;
        display: flex;
        justify-content: center;
    }

    .note {
        max-width: 100%;
        border: 1px solid black;
        padding: 10px;
        height: 40px;
        display: flex;
        justify-content: start;
    }
</style>
