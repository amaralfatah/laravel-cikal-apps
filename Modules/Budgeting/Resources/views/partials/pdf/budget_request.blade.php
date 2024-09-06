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
                Permintaan Anggaran
            </div>
            <div class="img" style="display: flex;">
                <img src="{{ asset('default.png') }}" alt="cikal">
                <h2>CIKAL</h2>
            </div>
        </div>
        <div class="additional-info" style="display: flex">
            <div class="satu">
                <label for="">NO. ANGGARAN:<p>{{ $query->budget_no }}</p></label>
                <label for="">LOKASI:<p>{{ $query->businessSite->name }}</p></label>
                <label for="">TANGGAL: <p>{{ \Carbon\Carbon::parse($query->created_at)->format('d/m/Y') }}</p>
                </label>

            </div>

            <div class="dua">
                <label for="">FUNCTION:<p>{{ $query->category->name }}</p></label>
                {{-- <label for="">Non Program:<p>.............................</p></label> --}}
                {{-- <label for="">{{ $query->category->name }}:<p>{{ $query->expenseCategory->name }}</p></label> --}}

            </div>

            <div class="tiga">
                {{-- <label for="">JENIS PERMINTAN ANGGARAN:<p></p></label> --}}
                <label for="">BUDGET TYPE:<p>{{ $query->budgetTypes->name }}</p></label>
                {{-- <p>...............................</p> --}}
                {{-- <p>{{ $query->budget_type }}:</p> --}}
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
                {{-- <th>FUNCTION (sebutkan)</th> --}}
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
                @if (!$item['split_units'])
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        {{-- <td>{{ $item['unit_name'] . ' (' . (blank($item['split_units'] ?? []) ? '' : 'Split bill') . ')' }} --}}
                        <td>{{ $item['unit_name'] . ' (' . (blank($item['split_units'] ?? []) ? '' : 'Multiple Units') . ')' }}
                        </td>
                        {{-- <td>{{ $item['coa_name'] . ' - ' . $item['coa_sub_name'] }}</td> --}}
                        <td>{{ $item['coa_name'] }}</td>
                        {{-- <td>{{ $item['category_name'] . ' - ' . $item['expense_name'] }}</td> --}}

                        <td>{{ $item['desc'] }}</td>
                        <td>{{ $item['invoice_number'] }}</td>
                        <td style="text-align: right">{{ $item['quantity'] }}</td>
                        <td style="text-align: right">{{ number_format($item['amount'], 0, ',') }}</td>
                        <td style="text-align: right">{{ number_format($item['final_amount'], 0, ',') }}</td>
                        <td></td>
                    </tr>
                @endif
                @foreach ($item['split_units'] ?? [] as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        {{-- <td colspan="2" style="border-right: 0px"> </td> --}}
                        {{-- <td style="border-left: 0px">&nbsp &nbsp - {{ $item['unit_name'] }}</td> --}}
                        {{-- <td colspan="2"> {{ $item['unit_name'] }}</td> --}}
                        <td> {{ $item['unit_name'] }}</td>
                        {{-- <td>{{ $item['coa_name'] . ' - ' . $item['coa_sub_name'] }}</td> --}}
                        <td>{{ $item['coa_name'] }}</td>
                        {{-- <td>{{ $item['category_name'] . ' - ' . $item['expense_name'] }}</td> --}}

                        <td>{{ $item['desc'] }}</td>
                        <td>{{ $item['invoice_number'] }} </td>
                        <td style="text-align: right">{{ $item['quantity'] }}</td>
                        <td style="text-align: right">{{ number_format($item['amount'], 0, ',') ?? '-' }}</td>
                        <td style="text-align: right">{{ number_format($item['final_amount'], 0, ',') }}</td>
                        <td></td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="border: none;"></td>
                <td class="print-background" colspan="3"
                    style="font-size: 1rem; text-align: right; background-color: #ddd;">
                    TOTAL PERMINTAAAN ANGGARAN:
                </td>
                <td class="print-background" style="font-size: 1rem; text-align: right; background-color: #ddd;">
                    {{ number_format($query->amount, 0, ',') }}</td>
            </tr>
            <tr >
                <td colspan="4" style="border: none;"></td>
                <td colspan="3" style="font-size: 1rem; text-align: right; border: none;">
                    TOTAL PEMBAYARAN (SETELAH DIPOTONG PAJAK)**:
                </td>
                {{-- <td class="print-background" style="font-size: 1rem; text-align: right; background-color: #ddd;">
                    {{ number_format($query->transactions[0]->final_total, 0, ',') }}
                </td> --}}
                <td></td>
                <td style="border: none;">
                    <h6 style="font-size: 0.75rem;"> **Diisi oleh FTA</h6>
                </td>

            </tr>
        </tfoot>
    </table>
    <div class="total"></div>

    {{-- <div cs --}}

    <div class="mb-3">
        <textarea placeholder="Notes:" class="kotak-cek" style="width: 100%;
        height: 72px;"
            id="exampleFormControlTextarea1" rows="3"></textarea>
    </div>

    @foreach ($dataTable as $item)
        @if (empty($item['unit_name']))
            <div class="page-break"></div>
        @endif
    @endforeach

    <div class="additional-info" style="display: flex; border: 1px solid black;">
        <div class="satu">
            <label for="">DIAJUKAN OLEH:
                <p>{{ $query->createdBy->first_name . ' ' . $query->createdBy->last_name }}</p>
            </label>
            <label for="">TANGGAL:
                <p>{{ \Carbon\Carbon::parse($query->created_at)->format('d/m/Y') }}</p>
            </label>
            <div class="kotak-cek" style="width: 70%;height: 15%;" readonly></div>
            <label for="">KETERANGAN SISTEM PEMBAYARAN: </label>
            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px">
                    @if($query['payment_type2'] == 'cash')
                    <p> x </p>
                    @endif
                </div>
                <h6>CASH MELALUI KASIR (Maks. Rp 1,000,000)</h6>
            </div>
            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px">
                    @if($query['payment_type2'] == 'credit_card')
                    <p> x </p>
                    @endif
                </div>
                <h6>CORPORATE CC</h6>
            </div>

            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px">
                    @if($query['payment_type2'] == 'bank_transfer')
                    <p> x </p>
                    @endif
                </div>
                <h6>TRANSFER</h6>
            </div>
        </div>

        <div class="dua">
            <label for="">DISETUJUI OLEH:
                {{-- <p>{{ $query->createdBy->first_name . ' ' . $query->createdBy->last_name }}</p> --}}
                <p>{{ optional($owner)['name'] }}</p>
            </label>
            <div style="display: flex; flex-direction: row;">
                <label for="">TANGGAL:
                    <p>{{ \Carbon\Carbon::parse(optional($owner)['created_at'])->format('d/m/Y') }}</p>
                </label>

                <label for="" style="margin-left: 1.5rem">MENGETAHUI,</label>
            </div>

            <div style="display: flex; flex-direction: row; margin-top: -10px;">
                <div style="flex: 1">
                    <div class="kotak-cek" style="width: 100%;height: 50px;" readonly></div>
                    <h6 style="font-size: 0.6rem">*Disetujui oleh Budget Owner atau yg telah ditunjuk</h6>
                </div>
                <div style="flex: 1">
                    <div class="kotak-cek" style="width: 100%;height: 50px;" readonly></div>
                    <h6 style="font-size: 0.6rem">(Optional)</h6>
                </div>
            </div>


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
                <p>{{ $query->budget_type == '2' ? $userContact['name'] : optional($query->contact)->supplier_business_name }}
                </p>
                <p></p>
            </label>
            <label for="">
                NAMA BANK:
                <p>{{ $query->budget_type == '2' ? $userContact['bank_details']->bank_name : optional($query->contact)->custom_field2 }}
                </p>
                <p></p>
            </label>
            <label for="">
                NAMA REKENING :
                <p>{{ $query->budget_type == '2' ? $userContact['bank_details']->account_holder_name : optional($query->contact)->custom_field3 }}
                </p>
                <p></p>
            </label>
            <label for="">
                NO. REKENING :
                <p>{{ $query->budget_type == '2' ? $userContact['bank_details']->account_number : optional($query->contact)->custom_field1 }}
                </p>
                <p></p>
            </label>
        </div>

        <div class="tiga">
            <label for="">CHECKLIST DOCUMENTS: </label>
            <div>

            </div>
            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px">
                    <p>x</p>
                </div>
                <h6>Submit form permintaan anggaran</h6>
            </div>

            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                <h6>
                    Supporting document ASLI - bukan copy/scan (pilih satu/lebih) :
                </h6>
            </div>

            <div class="" style="margin-left: 40px;">
                <div class="kotak2">
                    <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                    <h6>Invoice dari vendor</h6>
                </div>
                <div class="kotak2">
                    <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                    <h6>Faktur Pajak, jika ada tagihan PPN</h6>
                </div>
                <div class="kotak2">
                    <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                    <h6>Bills/Kwitansi (pembelian barang, makan, dll)
                    </h6>
                </div>
                <div class="kotak2">
                    <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                    <h6>Ticket (pesawat, kereta, travel, dll)
                    </h6>
                </div>
            </div>

            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                <h6>Lain-lain, sebutkan :................................
                    <p style="font-size: 0.5rem">(Optional)</p>
                </h6>

            </div>
            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                <h6>Khusus Advance :
                    <p></p>
                </h6>
            </div>

            <div style="margin-left: 40px;">
                <div class="kotak2">
                    <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                    <h6>Rincian alokasi & cost penggunaan advance
                        <p></p>
                    </h6>
                </div>
                <div class="kotak2">
                    <div class="kotak-cek-list" style="height: 20px; width: 30px"></div>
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
    <div style="margin-top: 9rem">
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
                                <tr style="padding: 0.25rem; height: 5rem;">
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
                        {{-- <p>STANDARD (10 WORKDAYS)</p> --}}
                        <p>{{ strtoupper($query->payment_type) }} (10 WORKDAYS)</p>
                        <label for="">TGL PROSES DI KEUANGAN:<p></p></label>
                        <label for="">TGL PENCAIRAN DANA**:<p></p></label>

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <h6 style="display: flex; justify-content: space-between;margin-top: 12%;">***Disarankan untuk men-scan semua --}}
    <h6 style="display: flex; justify-content: space-between;margin-top: 10%;">***Disarankan untuk men-scan semua
        dokumen dan supporting nya dalam satu file sebelum disubmit ke FTA
        <label for="">Update:<p></p></label>
    </h6>

</body>

</html>
<script>
    // window.onload = function() {
    //     // window.print();
    // };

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
            margin-top: 5rem;
        }

        /* ... the rest of the rules ... */

        th,
        .print-background {
            background-color: #ddd !important;
            -webkit-print-color-adjust: exact;
            /* For WebKit browsers */
            print-color-adjust: exact;
            /* For other browsers */
        }

        h6 {
            margin-top: 0;
            margin-bottom: 0;
            padding: 0;
        }

        .kotak {
            margin-left: 50%;
            /* margin-top: 10px;
        margin-bottom: 10px; */
            display: flex;
            /* gap: 0.5rem; */
        }

        .kotak-cek {
            /* width: 80%;
            height: 30%; */
            padding: 0px;
            /* margin-top: 21px; */
            margin-top: 0;
            margin-bottom: 0;
            border: 1px solid black;
        }

        .kotak-cek-list {
            width: 25px !important;
            height: 17px !important;
            /* background-color: #f0f0f0; */
            padding: 0px;
            /* margin-top: 21px; */
            /* margin-top: 5px; */
            margin-bottom: 0.5px;
            border: 1px solid black;
            /* Ensure background color if necessary */
        }
    }


    * {
        padding: 5px;
        font-family: "Francisco Display Pro", sans-serif;
    }

    p {
        margin-top: -5px;
    }

    h6 {
        margin-top: 0;
        margin-bottom: 0;
        padding: 0;
    }

    .kotak {
        margin-left: 50%;
        /* margin-top: 10px;
        margin-bottom: 10px; */
        display: flex;
        /* gap: 0.5rem; */
    }

    .satu,
    .dua,
    .tiga {
        width: 40%;
        display: flex;
        flex-direction: column;
    }

    .tiga label,
    .tiga h6 {
        margin: 0;
        padding: 0;
    }

    label {
        display: flex;
        gap: 1rem;
        height: 26px;
    }

    .kotak2 {
        display: flex;
        align-items: center;
        /* flex-direction: row; */
        gap: 0.25rem;
        height: 25px;
        margin-bottom: 0.25rem;
        padding: 0;
    }

    table {
        margin-top: 10px;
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
        /* margin-top: 21px; */
        margin-top: 0;
        margin-bottom: 0;
        border: 1px solid black;
    }

    .kotak-cek-list {
        width: 25px !important;
        height: 17px !important;
        /* background-color: #f0f0f0; */
        padding: 0px;
        /* margin-top: 21px; */
        /* margin-top: 5px; */
        margin-bottom: 2.5px;
        border: 1px solid black;
        /* Ensure background color if necessary */
    }

    .title {
        max-width: 80%;
        margin-bottom: 20px;
        border: 1px solid black;
        padding: 10px;
        display: flex;
        justify-content: center;
    }

    .note {
        max-width: 100%;
        border: 0.5rem solid black;
        padding: 10px;
        height: 40px;
        display: flex;
        justify-content: start;
    }
</style>
