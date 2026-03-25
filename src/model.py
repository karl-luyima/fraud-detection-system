# What this script does:
# 1. Loads the scaled features
# 2. Trains a Random Forest Classifier (supervised)
# 3. Saves the trained model
# Optimized for faster training and handling class imbalance

import pandas as pd
import joblib
from sklearn.ensemble import RandomForestClassifier
import os

# Ensure 'model' folder exists
os.makedirs("model", exist_ok=True)

# Load the raw dataset
csv_path = "data/creditcard.csv"
df = pd.read_csv(csv_path)
X = df.drop("Class", axis=1)  # Features
y = df["Class"]               # Labels: 0 = Normal, 1 = Fraud

# Load the pre-fitted scaler and scale features
scaler_path = "model/scaler.pkl"
scaler = joblib.load(scaler_path)
X_scaled = scaler.transform(X)

# Option 1: Train on a smaller subset (e.g., first 50,000 rows) for faster testing
# Uncomment for quick training
# X_scaled = X_scaled[:50000]
# y = y[:50000]

# Train Random Forest Classifier with class balance
model = RandomForestClassifier(
    n_estimators=50,        # fewer trees → faster
    n_jobs=-1,              # use all CPU cores
    random_state=42,
    class_weight='balanced' # handle class imbalance
)
model.fit(X_scaled, y)

# Save the trained model
model_path = "model/fraud_model.pkl"
joblib.dump(model, model_path)

print(f"Random Forest model trained and saved successfully at '{model_path}'!")