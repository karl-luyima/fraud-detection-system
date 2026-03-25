# What this script does:
# 1. Loads model and scaler
# 2. Predicts fraud for all transactions
# 3. Adds a column Fraud_Prediction to the DataFrame
# 4. Visualizes results

import pandas as pd
import joblib
import matplotlib.pyplot as plt
import os

# Ensure 'model' folder exists (just in case)
os.makedirs("model", exist_ok=True)

# Load dataset
csv_path = "data/creditcard.csv"
df = pd.read_csv(csv_path)
X = df.drop("Class", axis=1)

# Load scaler and Random Forest model
scaler_path = "model/scaler.pkl"
model_path = "model/fraud_model.pkl"
scaler = joblib.load(scaler_path)
model = joblib.load(model_path)

# Scale features
X_scaled = scaler.transform(X)

# Predict fraud
predictions = model.predict(X_scaled)  # 0 = Normal, 1 = Fraud
df['Fraud_Prediction'] = predictions

# Print a summary of the first 10 rows
print(df[['Class','Fraud_Prediction']].head(10))

# Visualize fraud vs normal
fraud = df[df['Fraud_Prediction'] == 1]
normal = df[df['Fraud_Prediction'] == 0]

# Convert Time from seconds to hours
df['Time_hours'] = df['Time'] / 3600

# Visualize fraud vs normal
fraud = df[df['Fraud_Prediction'] == 1]
normal = df[df['Fraud_Prediction'] == 0]

plt.figure(figsize=(10,6))
plt.scatter(normal['Amount'], normal['Time_hours'], label='Normal', alpha=0.5)
plt.scatter(fraud['Amount'], fraud['Time_hours'], label='Fraud', alpha=0.8, color='red')
plt.xlabel("Amount")
plt.ylabel("Time (hours)")
plt.title("Fraud vs Normal Transactions")
plt.legend()
plt.show()