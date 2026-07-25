REVISI BESAR 1
hilangkan Overhead %
Cohen's d 46 60 13 Ini sangat besar. Apakah baseline benar? Karena Cohen's d sebesar 60, perbaikki
Tambahkan grafik scalability blockchain dan pemanfaatan sumber daya (CPU, RAM, I/O) bila data tersedia.
OWASP: tampilkan confusion matrix atau risk summary. Misalnya Critical High, Medium, Low (jika ada)
Blockchain: Bagian blockchain menurut saya masih terlalu pendek. Saya ingin melihat Verification time vs Number of blocks. misalnya: 7, 100, 1000, 10000 blocks. Ini akan memperkuat scalability.
tambahkan fitur analisis data setelah running
tambahkan fitur download data dalam excel, setelah running
terakhir beri laporan 

Ringkasan Perubahan                       
                                            
  SecurityAnalyzer.php (Backend)          
                                            
  Fix Cohen's d — Formula dikoreksi dari    
  perbandingan vs baseline sintetis yang  
  near-zero (menyebabkan nilai 46–60)       
  menjadi perbandingan Encrypt vs Decrypt 
  distributions (paired comparison yang   
  benar):
  d = |μEnc − μDec| / σ_pooled
  Hasilnya akan jauh lebih realistis
  (biasanya < 1.0).                         
                                            
  T4 OWASP Risk Summary — Ditambahkan method
   buildOwaspRiskSummary() yang             
  mengklasifikasikan semua checks ke dalam
  matrix Critical / High / Medium / Low /   
  None × Pass / Fail.                     
                                          
  T5 Blockchain Scalability — Ditambahkan   
  method runBlockchainScalabilityBenchmark()
   yang menguji 7, 100, 1.000, 10.000 blocks
   secara sintetis dan mengukur build time +
   verify time + throughput (blocks/sec). 

  T5 Resource Usage — Ditambahkan           
  peak_memory_mb, mem_delta_mb, dan
  load_avg_1min.                            
                                          
  ---                                       
  index.php (Frontend)
                                            
  ┌────────────┬────────────────────────┐ 
  │   Fitur    │         Detail         │ 
  ├────────────┼────────────────────────┤
  │ Hapus      │ Dihapus dari tabel T1  │
  │ Overhead % │ dan T6                 │
  ├────────────┼────────────────────────┤   
  │ Cohen's d  │ Diupdate: "Cohen's d   │
  │ label      │ (Enc vs Dec)"          │   
  ├────────────┼────────────────────────┤ 
  │ Risk       │ T4 sekarang            │   
  │ Summary    │ menampilkan confusion  │   
  │ Matrix     │ matrix Critical/High/M │ 
  │            │ edium/Low × Pass/Fail  │   
  ├────────────┼────────────────────────┤ 
  │ Blockchain │ Card + canvas          │ 
  │  Scalabili │ chartT5Scale baru —    │
  │ ty Chart   │ otomatis tergambar     │   
  │            │ saat T5 run            │
  ├────────────┼────────────────────────┤   
  │ Resource   │ Peak RAM, Mem Delta,   │ 
  │ Usage di   │ CPU Load Avg           │   
  │ T5         │                        │
  ├────────────┼────────────────────────┤   
  │ Data       │ Setiap test selesai    │ 
  │ Analysis   │ muncul kartu analisis  │   
  │ otomatis   │ + interpretasi         │
  │            │ statistik              │   
  ├────────────┼────────────────────────┤ 
  │            │ Tombol "Export Excel"  │ 
  │ Export     │ di setiap tab setelah  │   
  │ Excel      │ run, menggunakan       │
  │            │ SheetJS                │   
  ├────────────┼────────────────────────┤ 
  │ Export All │ Tombol di Report tab   │ 
  │  Excel     │ untuk unduh semua test │   
  │            │  sekaligus             │
  ├────────────┼────────────────────────┤   
  │            │ Laporan terintegrasi   │ 
  │ Tab Report │ semua T1–T6, dengan    │   
  │            │ tombol Print/PDF       │
  └────────────┴────────────────────────┘