# What this script does:
# 1. Loads the dataset
# 2. Separates features from labels
# 3. Scales the features
# 4. Saves the scaler for later use

import pandas as pd
from sklearn.preprocessing import StandardScaler
import joblib
import os

# Ensure the 'model' folder exists
os.makedirs("model", exist_ok=True)

# Load CSV dataset
csv_path = "data/creditcard.csv"
df = pd.read_csv(csv_path)

# Separate features (X) and label (y)
X = df.drop("Class", axis=1)  # Features
y = df["Class"]               # Labels: 0 = Normal, 1 = Fraud

# Scale the features
scaler = StandardScaler()
X_scaled = scaler.fit_transform(X)

# Save the scaler for future use
scaler_path = "model/scaler.pkl"
joblib.dump(scaler, scaler_path)

print(f"Preprocessing complete. Features scaled and scaler saved at '{scaler_path}'.")