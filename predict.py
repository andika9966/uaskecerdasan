"""Adapter prediksi SiberSmart AI. Input/output JSON melalui stdin/stdout."""
import json
import sys
from pathlib import Path

# TODO: Hubungkan ke model_prediksi.pkl asli dari Tugas 4
MODEL = Path(__file__).with_name("model_prediksi.pkl")

def main():
    features = json.load(sys.stdin)
    import joblib
    model = joblib.load(MODEL)
    row = [[features["nilai_kuis"], features["waktu_pengerjaan"], features["jumlah_salah"]]]
    print(json.dumps({"kategori": str(model.predict(row)[0]).upper()}))

if __name__ == "__main__":
    main()
