<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>LAPORAN PERTANGGUNGJAWABAN</title>
	<style type="text/css">
        * {
            padding: 5px;
            font-family: "Francisco Display Pro", sans-serif;
        }

        h2 {
            font-family: Arial Rounded MT Bodoni;
            color: rgb(24, 24, 132);
        }

        h5 {
            margin-top: 8px;
            margin-bottom: 8px;
        }

        img {
            width: 50px;
            height: 50px;
        }

        .img {
            width: 0%;
            margin-top: -80px;
            margin-left: 81%;
            -webkit-align-items: center;
            align-items: center;
        }

        .kotak-cek {
            padding: 0px;
            margin-top: 21px;
            border: 1px solid black;
        }

        .kotak {
            margin-left: 60%;
            margin-top: -30px;
            margin-bottom: 10px;
            display: flex;
            gap: 1rem;
        }

        .satu,
        .dua {
            width: 50%;
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 11pt;
            display: flex;
            gap: 1rem;
            height: 26px;
        }

        .kotak2 {
            display: flex;
            gap: 1rem;
            height: 40px;
        }

        .kotak3 > .kotak-cek {
            height: 550px;
            margin-bottom: 20px;
            width: 100%;
            border: 1px solid black;
        }

        table {
            margin-top: 0px;
            border-collapse: collapse;
            width: 100%;
        }

        .form-control {
            display: flex;
        }

        th,
        td {
            border: 1px solid black;
            padding: 12px;
            font-size: 10pt;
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

        .footer {
            margin-top: 0%;
        }


        @media print {

            body {
                font-size: 8pt;
            }

            label {
                font-size: 8pt;
            }

            th, td, table, .kotak-cek, .kotak, .kotak2 {
                page-break-inside: avoid;
            }

            div.kotak2.ktk {
                margin-top: 30%;
                padding: 100%;
            }

            .kotak2 {
                margin-top: -23px;
                height: 46px;
            }

            .kotak-cek {
                padding: 0px;
                margin-top: 15px;
                border: 1px solid black;
            }

            div.kotak3 > .kotak-cek {
                height: 370px;
            }

            .cek2 > .kotak2 > .kotak-cek {
                width: 40%;
                height: 40px;
            }

            div.cek3 {
                display: flex;
                gap: 6rem;
                white-space: nowrap;
            }

            img {
                width: 40px;
                height: 40px;
            }

            .img {
                margin-top: -70px;
            }

            div.tiga {
                margin-left: -40%;
            }

            .kotak3 {
                margin-top: -3%;
            }

            .footer > .foot > .additional-info {
                margin-top: -8px !important;
            }

        }

	</style>
</head>
<body>
<div class="header">
	<div class="title-container" style="margin-bottom: -27px;">
		<div class="title">
			<h5><span>LAPORAN PERTANGGUNGJAWABAN</span></h5>
		</div>
		<div class="img" style="display: flex; align-items: center;">
			<img src="{{ asset('default.png') }}" alt="">
			<h2>CIKAL</h2>
		</div>
	</div>
	<div class="additional-info" style="display: flex">
		<div class="satu">
			<label for="">NO. ADVANCE : {{ $query->budget_no }}
				<p></p></label>
			<label for=""
			>NAMA : {{ $query->added_by }}
				<p></p
				></label>

			<table>
				<thead>
				<tr>
					<th>Lokasi</th>
					<th>Tgl. Penerimaan
					</th>
				</tr>
				</thead>
				<tbody>
				<tr>
					<td>{{$query->units_name }}</td>
					<td> {{ collect( $query->transactions)->pluck('settlement_date')->join('') }}</td>
				</tr>
				</tbody>
			</table>

		</div>

		<div class="dua" style="margin-left: 150px;
          margin-top: 26px;">
			<label for=""
			>TANGGAL : {{ format_datetime($query->budget_date_at) }}
				<p></p
				></label>

			<table>
				<thead>
				<tr>
					@php
						$status = collect($query->transactions)->pluck('payment_status')->unique();
							  if (collect($status)->contains('paid') && !blank($query->attachments??[])){
								  $statusAccountability = 'Open';
							  }else { 'Close'; }
					@endphp
					<th>Status</th>
					<th>Total Penerimaan
					</th>
				</tr>
				</thead>

				<tbody>
				<tr>
					<td>{{ $statusAccountability }}</td>
					<td> {{ format_currency(collect($query->transactionPayments)->pluck('amount')->join('')) }}</td>
				</tr>
				</tbody>
			</table>

		</div>
	</div>
</div>
</div>

<table>
	<thead>
	<tr>
		<th colspan="6" style="align-items: center; text-align: center;
          vertical-align: middle; padding: 8px;">Detail
		</th>
	</tr>
	<tr>
		<th>BUSINESS UNIT</th>
		<th>DESCRIPTION</th>
		<th>UNIT</th>
		<th>Advance</th>
		<th>Actual</th>
		<th>Difference</th>
	</tr>
	</thead>
	<tbody>
	<tr>
		<td>{{ $query->units_name }}</td>
		<td> {{ $query->desc }}</td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>
	</tbody>
	<tfoot>
	<tr>
		<td colspan="1"></td>
		<td colspan="2" style="text-align: right">TOTAL:</td>
		<td>0</td>
		<td>0</td>
		<td>0</td>
	</tr>
	</tfoot>
</table>
<div class="total"></div>

<div class="kotak">
	<div
			id="total_pembayaran"
			class="kotak-cek" style="margin-bottom: -10px;
        margin-top: 20px;
        padding: 6px;
        text-align: -webkit-center; background-color: #ddd; width: 100%;"
			style="height: 50%; width: 50%"
			readonly
	>
		Anggaran Sesuai/Kurang/Lebih
	</div>
	<br />
</div>

<div class="kotak3">
	<div
			class="kotak-cek"
	>
		<div class="additional-info" style="display: flex">
			<div class="satu" style="width: 100%">
				<label for="">MANDATORY CHECKLIST DOCUMENTS: </label>

				<div class="kotak2">
					<div
							class="kotak-cek"
							style="height: 30px; width: 30px"
					></div>
					<h6>Copy approved Permintaan Anggaran dari advance ybs</h6>
				</div>
				<div class="kotak2">
					<div
							class="kotak-cek"
							style="height: 30px; width: 30px"
					></div>
					<h6>Supporting document (ASLI), pilih satu/lebih</h6>
				</div>

				<div class="cek2" style="margin-left: 40px">
					<div class="kotak2">
						<div
								class="kotak-cek"
								style="height: 30px; width: 30px"
						></div>
						<h6>Invoice dari vendor, hotels, dll</h6>
					</div>
					<div class="kotak2">
						<div
								class="kotak-cek"
								style="height: 30px; width: 30px"
						></div>
						<h6>Faktur pajak, jika ada PPN</h6>
					</div>
					<div class="kotak2">
						<div
								class="kotak-cek"
								style="height: 30px; width: 30px"
						></div>
						<h6>Bills/Kwitansi, misal: pembelian barang, makan, dll</h6>
					</div>
					<div class="kotak2">
						<div
								class="kotak-cek"
								style="height: 30px; width: 30px"
						></div>
						<h6>Ticket, misal: pesawat, kereta</h6>
					</div>
				</div>

				<div class="cek3" style="display:flex; gap: 4rem">
					<div class="sejajar2">
						<div class="kotak2">
							<div
									class="kotak-cek"
									style="height: 30px; width: 30px"
							></div>
							<h6>Ada Sisa Lebih Advance ?:</h6>
						</div>

						<div class="cek2" style="margin-left: 40px">
							<div class="kotak2">
								<div
										class="kotak-cek"
										style="height: 30px; width: 30px"
								></div>
								<h6>Bukti bank transfer ke HO</h6>
							</div>
							<div class="kotak2">
								<div
										class="kotak-cek"
										style="height: 30px; width: 30px"
								></div>
								<h6>Petty Cash In receipt</h6>
							</div>
						</div>
					</div>

					<div class="sejajar2">
						<div class="kotak2">
							<div
									class="kotak-cek"
									style="height: 30px; width: 30px"
							></div>
							<h6>Ada Sisa Lebih Advance ?:</h6>
						</div>

						<div class="cek2" style="margin-left: 40px">
							<div class="kotak2">
								<div
										class="kotak-cek"
										style="height: 30px; width: 30px"
								></div>
								<h6>Bukti bank transfer ke HO</h6>
							</div>
							<div class="kotak2">
								<div
										class="kotak-cek"
										style="height: 30px; width: 30px"
								></div>
								<h6>Petty Cash In receipt</h6>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="tiga">
				<div class="mb-3">
              <textarea
		              placeholder="Note"
		              class="kotak-cek" style="padding: 20px;"
		              id="exampleFormControlTextarea1"
		              rows="3"
              ></textarea>
					<h6>
						** Jika nominal transaksi < 1,000,000,- disarankan melalui Kasir
					</h6>
				</div>
			</div>
		</div>
	</div>
</div>
</div>


<div class="footer">
	<div class="foot"
	     style="height: 100%; width: 100%;border:1px solid black"
	     readonly
	>
		<div class="additional-info" style="display: flex;width: 100%;">
			<div class="satu">
				<label for=""
				>Diajukan oleh,</label>
			</div>

			<div class="dua">
				<label for="">
					Disetujui oleh,</label>
			</div>

			<div class="tiga" style="margin-left: 10px;">
				<label for="" style="white-space: nowrap;">
					Diterima oleh,</label>
			</div>
		</div>
		<div class="additional-info" style="display: flex;width: 100%;margin-top: 60px;
  margin-left: -1%;">
			<div class="satu">
				<label for=""
				>(Yang Mengajukan Advance)
				</label>
			</div>

			<div class="dua">
				<label for="">
					(Budget Owner)
				</label>
			</div>

			<div class="tiga" style="margin-left: 10px;">
				<label for="" style="white-space: nowrap;">
					(FTA / Kasir)
				</label>
			</div>


		</div>
	</div>
	<h6 style="display: flex; justify-content: space-between;">***Disarankan untuk men-scan semua dokumen dan supporting
		nya dalam satu file sebelum disubmit ke FTA
		<label for="" style="font-size: 10px;">Update:<p></p></label></h6>
	<script>
        window.onload = function() {
            window.print();
        };
	</script>
</body>

</html>