from flask import Flask, render_template, request, redirect, url_for, flash, Response
import sqlite3
import csv
import io

app = Flask(__name__)
app.secret_key = "kunci_rahasia_mahasiswa"
DB_NAME = "mahasiswa.db"


def get_db_connection():
    conn = sqlite3.connect(DB_NAME)
    conn.row_factory = sqlite3.Row
    return conn


def init_db():
    conn = get_db_connection()
    conn.execute("""
        CREATE TABLE IF NOT EXISTS mahasiswa (
            nim TEXT PRIMARY KEY,
            nama TEXT NOT NULL,
            jurusan TEXT NOT NULL,
            kelas TEXT NOT NULL
        )
    """)
    conn.commit()
    conn.close()


# READ & CREATE - Halaman Utama
@app.route("/", methods=["GET", "POST"])
def index():
    conn = get_db_connection()

    if request.method == "POST":
        nim = request.form["nim"].strip()
        nama = request.form["nama"].strip()
        jurusan = request.form["jurusan"].strip()
        kelas = request.form["kelas"].strip()

        try:
            conn.execute(
                "INSERT INTO mahasiswa (nim, nama, jurusan, kelas) VALUES (?, ?, ?, ?)",
                (nim, nama, jurusan, kelas)
            )
            conn.commit()
            flash("Data mahasiswa berhasil ditambahkan!", "success")
        except sqlite3.IntegrityError:
            flash("Gagal! NIM sudah terdaftar.", "danger")
        
        conn.close()
        return redirect(url_for("index"))

    # Ambil semua data mahasiswa
    mahasiswa = conn.execute("SELECT * FROM mahasiswa ORDER BY nim ASC").fetchall()
    
    # Hitung statistik otomatis dari database
    total_mhs = len(mahasiswa)
    total_jurusan = len(set(m["jurusan"] for m in mahasiswa))
    total_kelas = len(set(m["kelas"] for m in mahasiswa))
    
    conn.close()
    return render_template(
        "index.html", 
        mahasiswa=mahasiswa,
        total_mhs=total_mhs,
        total_jurusan=total_jurusan,
        total_kelas=total_kelas
    )


# UPDATE - Halaman & Proses Ubah Data
@app.route("/edit/<nim>", methods=["GET", "POST"])
def edit(nim):
    conn = get_db_connection()
    mhs = conn.execute("SELECT * FROM mahasiswa WHERE nim = ?", (nim,)).fetchone()

    if mhs is None:
        conn.close()
        flash("Data mahasiswa tidak ditemukan!", "danger")
        return redirect(url_for("index"))

    if request.method == "POST":
        nama = request.form["nama"].strip()
        jurusan = request.form["jurusan"].strip()
        kelas = request.form["kelas"].strip()

        conn.execute("""
            UPDATE mahasiswa
            SET nama = ?, jurusan = ?, kelas = ?
            WHERE nim = ?
        """, (nama, jurusan, kelas, nim))
        conn.commit()
        conn.close()
        flash("Data berhasil diubah!", "success")
        return redirect(url_for("index"))

    conn.close()
    return render_template("edit.html", mhs=mhs)


# DELETE - Proses Hapus Data
@app.route("/hapus/<nim>", methods=["POST"])
def hapus(nim):
    conn = get_db_connection()
    cursor = conn.execute("DELETE FROM mahasiswa WHERE nim = ?", (nim,))
    conn.commit()
    conn.close()

    if cursor.rowcount > 0:
        flash("Data berhasil dihapus!", "success")
    else:
        flash("Data mahasiswa tidak ditemukan!", "danger")

    return redirect(url_for("index"))


# EXPORT KE CSV / EXCEL
@app.route("/export")
def export_csv():
    conn = get_db_connection()
    mahasiswa = conn.execute("SELECT * FROM mahasiswa ORDER BY nim ASC").fetchall()
    conn.close()

    output = io.StringIO()
    writer = csv.writer(output)
    writer.writerow(["NIM", "Nama Lengkap", "Program Studi / Jurusan", "Kelas"])
    
    for m in mahasiswa:
        writer.writerow([m["nim"], m["nama"], m["jurusan"], m["kelas"]])

    return Response(
        output.getvalue(),
        mimetype="text/csv",
        headers={"Content-Disposition": "attachment;filename=data_mahasiswa_vokasi_unesa.csv"}
    )


if __name__ == "__main__":
    init_db()
    app.run(debug=True)