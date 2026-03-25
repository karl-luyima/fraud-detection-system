import pandas as pd
import joblib
import numpy as np

# Load model and scaler
model = joblib.load("model/fraud_model.pkl")
scaler = joblib.load("model/scaler.pkl")

# Load dataset
df = pd.read_csv("data/creditcard.csv")

# Select fraud and normal examples
fraud_example = df[df['Class'] == 1].iloc[0]  # First fraud
normal_example = df[df['Class'] == 0].iloc[0]  # First normal

# Drop label
fraud_features = fraud_example.drop("Class").to_frame().T  # keep as DataFrame
normal_features = normal_example.drop("Class").to_frame().T

# Scale features (DataFrame preserves column names)
fraud_scaled = scaler.transform(fraud_features)
normal_scaled = scaler.transform(normal_features)

# Predict
print("Fraud prediction:", model.predict(fraud_scaled))    # should output 1
print("Normal prediction:", model.predict(normal_scaled))  # should output 0