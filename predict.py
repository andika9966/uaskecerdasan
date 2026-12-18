"""Prediksi kategori kemampuan dengan pohon keputusan sederhana.

Input JSON: nilai_kuis, waktu_pengerjaan, dan jumlah_salah.
Pohon mengikuti batas kategori yang digunakan aplikasi: <60, 60-79, dan >=80.
"""
import json
import sys


def predict_category(features: dict) -> str:
    score = float(features["nilai_kuis"])

    # Pohon keputusan:
    # nilai_kuis < 60  -> RENDAH
    # nilai_kuis >= 60 dan < 80 -> SEDANG
    # nilai_kuis >= 80 -> TINGGI
    if score < 60:
        return "RENDAH"
    if score < 80:
        return "SEDANG"
    return "TINGGI"


def main() -> None:
    features = json.load(sys.stdin)
    print(json.dumps({"kategori": predict_category(features)}))


if __name__ == "__main__":
    main()
