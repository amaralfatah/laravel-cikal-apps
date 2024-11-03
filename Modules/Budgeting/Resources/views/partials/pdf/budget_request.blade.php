    <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Budget Request {{ $query->budget_no }}</title>
</head>

<body>
    <div class="">
        <div class="header-request-title">
            <div class=" request-budget-title">
                Permintaan Anggaran
            </div>
            <div class="logo">
                <img src="{{ asset('default.png') }}" alt="cikal" style="height: 50px;width:50px">
                <h2>CIKAL</h2>
            </div>
        </div>
        <div class="additional-info">
            <div>
                <div class="gap-form">
                    <div class="label">NO. ANGGARAN</div>
                    <div class="value">: {{ $query->budget_no }}</div>
                </div>
                <div class="gap-form">
                    <div class="label">LOKASI</div>
                    <div class="value">: {{ $query->businessSite->name }}</div>
                </div>
                <div class="gap-form">
                    <div class="label">TANGGAL</div>
                    <div class="value">: {{ Carbon::parse($query->created_at)->format('d/m/Y') }}</div>
                </div>
            </div>
            <div class="gap-form">
                <div class="label">FUNCTION (sebutkan)</div>
                <div class="value">: {{ $query->category->name }}</div>
            </div>
            <div class="gap-form">
                <div class="label">BUDGET TYPE</div>
                <div class="value">: {{ $query->budgetTypes->name }}</div>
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
                        <td>{{ $item['unit_name'] . ' (' . (blank($item['split_units'] ?? []) ? '' : 'Multiple Units') . ')' }}
                        </td>
                        <td>{{ $item['coa_name'] }}</td>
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
                        <td> {{ $item['unit_name'] }}</td>
                        <td>{{ $item['coa_name'] }}</td>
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
            <tr>
                <td colspan="4" style="border: none;"></td>
                <td colspan="3" style="font-size: 1rem; text-align: right; border: none;">
                    TOTAL PEMBAYARAN (SETELAH DIPOTONG PAJAK)**:
                </td>
                <td></td>
                <td style="border: none;">
                    <h6 style="font-size: 0.75rem;"> **Diisi oleh FTA</h6>
                </td>

            </tr>
        </tfoot>
    </table>
    <div class="total"></div>

    <div class="mb-3">
        <textarea placeholder="NOTES:" class="kotak-cek" style="width: 100%;
        height: 72px;"
            id="exampleFormControlTextarea1" rows="3">{{ $query->note }}</textarea>
    </div>

    @foreach ($dataTable as $item)
        @if (empty($item['unit_name']))
            <div class="page-break"></div>
        @endif
    @endforeach

    <div class="additional-info" style="display: flex; border: 1px solid black;">
        <div >
            <div class="gap-form">
                <div class="label">DIAJUKAN OLEH</div>
                <div class="value">: {{ $query->createdBy->first_name . ' ' . $query->createdBy->last_name }}</div>
            </div>
            <div class="gap-form">
                <div class="label">Tanggal</div>
                <div class="value">: {{ Carbon::parse($query->created_at)->format('d/m/Y') }}</div>
            </div>
            <div class="kotak-cek" style="width: 70%;height: 15%;" readonly></div>
            <label for="">KETERANGAN SISTEM PEMBAYARAN: </label>
            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px">
                    @if ($query['payment_type2'] == 'cash')
                        <p style="margin: 0; padding: 0;"> x </p>
                    @endif
                </div>
                <h6>CASH MELALUI KASIR (Maks. Rp 1,000,000)</h6>
            </div>
            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px">
                    @if ($query['payment_type2'] == 'credit_card')
                        <p style="margin: 0; padding: 0;"> x </p>
                    @endif
                </div>
                <h6>CORPORATE CC</h6>
            </div>

            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px">
                    @if ($query['payment_type2'] == 'bank_transfer')
                        <p style="margin: 0; padding: 0;"> x </p>
                    @endif
                </div>
                <h6>TRANSFER</h6>
            </div>
        </div>
        <div class="">
            <div class="gap-form">
                <div class="label">DISETUJUI OLEH</div>
                <div class="value">: {{ optional($owner)['name'] }}</div>
            </div>
            <div class="gap-form">
                <div class="label">TANGGAL</div>
                <div class="value">: {{ Carbon::parse(optional($owner)['created_at'])->format('d/m/Y') }}</div>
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

            <div class="gap-form">
                <div class="label">DITERIMA OLEH</div>
                <div class="value">:</div>
            </div>
             <div class="gap-form">
                <div class="label">PARAF & TANGGAL</div>
                <div class="value"></div>
            </div>
            <div style="margin-top: 20px"></div>
            @if ($query->payment_type2 == 'credit_card')                
                <div class="gap-form">
                    <div class="label">NO KARTU CCC</div>
                    <div class="value">:</div>
                </div>
            @endif
            <div class="gap-form">
                <div class="label">NAMA VENDOR ****</div>
                <div class="value">: {{ $query->budget_type == '2' ? $userContact['name'] : optional($query->contact)->supplier_business_name }}</div>
            </div>
            @if ($query->payment_type2 == 'bank_transfer')
                <div class="gap-form">
                    <div class="label">NAMA BANK</div>
                    <div class="value">: {{ $query->budget_type == '2' ? $userContact['bank_details']->bank_name : optional($query->contact)->custom_field2 }}</div>
                </div>
                <div class="gap-form">
                    <div class="label">NAMA REKENING</div>
                    <div class="value">: {{ $query->budget_type == '2' ? $userContact['bank_details']->account_holder_name : optional($query->contact)->custom_field3 }}</div>
                </div>
                <div class="gap-form">
                    <div class="label">NO. REKENING</div>
                    <div class="value">: {{ $query->budget_type == '2' ? $userContact['bank_details']->account_number : optional($query->contact)->custom_field1 }}</div>
                </div>
            @endif
        </div>

        <div class="tiga">
            <label for="">CHECKLIST DOCUMENTS: </label>
            <div>

            </div>
            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px">
                </div>
                <h6>Submit form permintaan anggaran</h6>
            </div>

            <div class="kotak2">
                <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                <h6>
                    Supporting document ASLI - bukan copy/scan (pilih satu/lebih) :
                </h6>
            </div>

            <div class="" style="margin-left: 40px;margin-top:15px">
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

            <div class="kotak2" style="margin-top:15px">
                <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                <h6 style="margin-top:30px">Lain-lain, sebutkan :
                    <p style="font-size: 10px;margin-top:-2px;margin-left:70px">(Optional)</p>
                </h6>

            </div>
            <div class="kotak2" style="margin-top:30px">
                <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                <h6>Khusus Advance :
                </h6>
            </div>

            <div style="margin-left: 40px;">
                <div class="kotak2">
                    <div class="kotak-cek-list" style="height: 25px; width: 30px"></div>
                    <h6>Rincian alokasi & cost penggunaan advance

                    </h6>
                </div>
                <div class="kotak2">
                    <div class="kotak-cek-list" style="height: 20px; width: 30px"></div>
                    <h6>Apakah ada outstanding advance (> 1 bulan)?
                    </h6>
                </div>
                <h4 style="margin-top: -3px">Sebutkan No Anggaran :</h4>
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

                    <div class="">
                        <p class="label">DIPERIKSA OLEH BAG. KEUANGAN</p>
                        <label for="">TANGGAL:<p></p></label>
                        <label for="">PARAF<p>
                            <div class="kotak-cek" style="width: 50%;height: 60px;" readonly></div>
                            </p>
                        </label>

                    </div>

                    <div class="" style="margin-right: 80px">
                        <p class="label">{{ strtoupper($query->payment_type) }} (10 WORKDAYS)</p>
                        <label for="">TGL PROSES DI KEUANGAN:<p></p></label>
                        <label for="">TGL PENCAIRAN DANA**:<p></p></label>

                    </div>
                </div>
            </div>
        </div>
    </div>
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
<style lang="sass">
    @page {
        size: A4;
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
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }

    * {
        padding: 5px;
        font-family: "Francisco Display Pro", sans-serif;
    }

    /* p {
        margin-top: -5px;
        font-weight: normal
    } */

    h6 {
        margin-top: 0;
        margin-bottom: 0;
        padding: 0;
    }

    textarea {
        font-weight: bold;
        padding: 10px !important;
        font-size: 14px
    }

    textarea::placeholder {
        font-weight: bold;
        color: black;
    }

    .kotak {
        margin-left: 50%;
        /* margin-top: 10px;
        margin-bottom: 10px; */
        display: flex;
        /* gap: 0.5rem; */
    }

    .additional-info {
        display: flex;
        font-size: 14px;
        justify-content: space-between;
    }

    .gap-form {
        display: flex;
        background-color: red:
    }

    .label {
        /* Adjust this value based on the longest label */
        flex-shrink: 0;
        font-weight: bold;
        letter-spacing: 0px !important;

    }

    .additional-info > div:first-child {
        .label {
            width: 120px;
        }
    }

    .value {
        flex-grow: 1;

    }

    /* .satu,
    .dua,
    .tiga {
        width: 40%;
        display: flex;
        flex-direction: column;
    } */

    .tiga label,
    .tiga h6 {
        margin: 0;
        padding: 0;
    }

    label {
        font-weight: bold;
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
        font-size: 20px;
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


    .kotak-cek {
        padding: 0px;
        margin-top: 0;
        margin-bottom: 0;
        border: 1px solid black;
    }

    .kotak-cek-list {
        width: 25px !important;
        height: 17px !important;
        padding: 0px;
        margin-bottom: 2.5px;
        border: 1px solid black;
        display: flex;
        align-items: center;
        justify-content: center;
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
        height: 40px;
        display: flex;
        justify-content: start;
        padding: 10px;
    }

    .header-request-title {
        display: flex;
        align-items: center;
        gap: 5px;

        .request-budget-title {
            border: 2px solid black;
            width: 100% !important;
            font-weight: bold;
            font-size: 26px;
            display: flex;
            justify-content: center;
            align-items: center;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .logo {
            display: flex;
            align-items: center
        }

        h2 {
            color: #293773;
            font-size: 24px;

        }
    }
</style>
