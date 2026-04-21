from flask import Flask, request, jsonify
import joblib
import pandas as pd
import numpy as np

app = Flask(__name__)

# Load trained model and scaler
model = joblib.load("model/fraud_model.pkl")
scaler = joblib.load("model/scaler.pkl")

# Load column names from your dataset (except 'Class')
columns = pd.read_csv("data/creditcard.csv").drop("Class", axis=1).columns.tolist()

@app.route('/')
def home():
    return "Fraud Detection API is running"

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json()

        # Validate input
        if 'features' not in data:
            return jsonify({"error": "Missing 'features' key"}), 400

        # Convert list to DataFrame with proper columns
        features = pd.DataFrame([data['features']], columns=columns)

        # Scale features
        features_scaled = scaler.transform(features)

        # Predict
        prediction = model.predict(features_scaled)[0]

        result = "Fraud" if prediction == 1 else "Normal"
        return jsonify({"prediction": result})

    except Exception as e:
        return jsonify({"error": str(e)}), 500

if __name__ == "__main__":
    app.run(debug=True, use_reloader=False)