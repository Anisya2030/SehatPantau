import warnings
warnings.filterwarnings("ignore")

import sys
import json
import joblib
import pandas as pd
import os

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "model.pkl")

try:

    if len(sys.argv) != 6:
        raise ValueError("Jumlah parameter tidak sesuai")

    systolic = float(sys.argv[1])
    diastolic = float(sys.argv[2])
    spo2 = float(sys.argv[3])
    heart_rate = float(sys.argv[4])
    weight = float(sys.argv[5])

    input_data = pd.DataFrame([{
        "systolic": systolic,
        "diastolic": diastolic,
        "spo2": spo2,
        "heart_rate": heart_rate,
        "weight": weight
    }])

    model = joblib.load(MODEL_PATH)

    prediction = model.predict(input_data)[0]

    label_map = {
        0: "DANGER",
        1: "NORMAL",
        2: "WARNING"
    }

    prediction_label = label_map.get(int(prediction), "UNKNOWN")

    print(json.dumps({
        "status": "success",
        "prediction_label": prediction_label
    }))

except Exception as e:

    print(json.dumps({
        "status": "error",
        "message": str(e)
    }))