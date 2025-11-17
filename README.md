Halaman index.php adalah halaman utama yang menampilkan seluruh data barang dalam bentuk tabel. Data ditarik dari database menggunakan query SELECT * FROM data_barang. Di halaman ini, user dapat melihat gambar barang, nama, kategori, harga, hingga stok yang tersedia. Selain itu, halaman ini juga menyediakan tombol untuk menambah data baru, mengubah data yang sudah ada, atau menghapus data tertentu.
Bagian ini dirancang sebagai pusat navigasi utama untuk seluruh proses CRUD.
<img width="1317" height="601" alt="Screenshot 2025-11-17 141914" src="https://github.com/user-attachments/assets/2646a0b5-40e2-44b6-8770-e0ceb64e98e4" />
Halaman tambah.php digunakan untuk memasukkan data baru ke dalam database. Di halaman ini terdapat form input yang berisi nama barang, kategori, harga jual, harga beli, stok, serta fitur upload gambar. Ketika form disubmit, data akan disimpan ke database melalui query INSERT INTO, dan gambar akan diunggah ke folder /gambar.
Halaman ini memastikan proses penambahan data dapat dilakukan dengan mudah dan cepat.
<img width="1352" height="641" alt="Screenshot 2025-11-17 142746" src="https://github.com/user-attachments/assets/1de2976e-1dbc-48c6-8846-8797487ad003" />
Halaman ubah.php digunakan untuk mengedit data barang berdasarkan ID yang dipilih dari halaman index. Saat pertama kali halaman dibuka, form akan otomatis terisi dengan data lama sehingga user dapat melihat nilai sebelumnya.
User bisa mengubah nama, kategori, harga jual, harga beli, stok, dan bahkan mengganti gambar barang. Jika tidak memilih gambar baru, sistem akan mempertahankan gambar lama.
Setelah tombol update ditekan, data diperbarui menggunakan query UPDATE.
<img width="751" height="642" alt="Screenshot 2025-11-17 142807" src="https://github.com/user-attachments/assets/67554f5f-05d9-437e-9789-3d7b8750ab80" />
Halaman hapus.php berfungsi untuk menghapus data barang dari database berdasarkan ID. Selain menghapus record, sistem juga akan menghapus file gambar barang yang tersimpan di folder /gambar jika file tersebut masih ada.
Setelah proses penghapusan selesai, user akan diarahkan kembali ke halaman index.
Proses ini memastikan data yang dihapus benar-benar bersih baik dari database maupun file sistem.
<img width="728" height="207" alt="Screenshot 2025-11-17 142824" src="https://github.com/user-attachments/assets/f1932b11-ca4e-4bcf-8bae-7a61f1c1331f" />
