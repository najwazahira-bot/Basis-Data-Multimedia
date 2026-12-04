import cv2
import numpy as np
import sys

def ekstrak_fitur(nama_file):
    gambar = cv2.imread(nama_file)
    if gambar is None:
        print("Gagal membaca", nama_file)
        sys.exit()

    gambar = cv2.resize(gambar, (256, 256))
    hsv = cv2.cvtColor(gambar, cv2.COLOR_BGR2HSV)
    hist = cv2.calcHist(
        [hsv], [0, 1, 2], None,
        [8, 8, 8], [0, 180, 0, 256, 0, 256]
    )
    fitur = hist.flatten()
    return fitur / fitur.sum()

def cosine_similarity(a, b):
    penyebut = np.linalg.norm(a) * np.linalg.norm(b)
    if penyebut == 0:
        return 0.0
    return float(np.dot(a, b) / penyebut)

fitur1 = ekstrak_fitur("gambar1.jpeg")
fitur2 = ekstrak_fitur("gambar2.jpeg")

skor = cosine_similarity(fitur1, fitur2)
print(f"Skor kemiripan gambar1 vs gambar2: {skor:.4f} ({skor * 100:.2f}%)")

skor_sama = cosine_similarity(fitur1, fitur1)
print(f"Skor kemiripan gambar1 vs dirinya sendiri: {skor_sama:.4f}")