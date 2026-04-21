#  Fraud Detection System

This project is a machine learning-based fraud detection system built using Python (Flask) and Laravel. It predicts whether a financial transaction is fraudulent or normal using a trained classification model.

The system uses a Laravel web dashboard for user interaction and a Flask API that serves the machine learning model for real-time predictions.

---

## How the System Works

1. The user enters transaction feature values in the Laravel dashboard  
2. Laravel sends the data to the Flask API  
3. The Flask API preprocesses and scales the data  
4. A trained machine learning model makes a prediction  
5. The result (Fraud or Normal) is returned to the dashboard and displayed to the user  

###  Architecture Flow


Laravel UI (Frontend)
↓
Transaction Feature Input (30 values)
↓
Flask API (/predict endpoint)
↓
Pre-trained ML Model (Scikit-learn)
↓
Prediction Result (Fraud / Normal)
↓
Displayed on Laravel Dashboard


---

##  Features

- Web-based dashboard for transaction input  
- Real-time fraud prediction using ML model  
- Flask API backend for model inference  
- Pre-trained Scikit-learn model with scaler  
- Example transaction inputs for testing  
- Separation of frontend (Laravel) and ML backend (Flask)  

---

## Folder Structure


fraud-detection-system/
│
├── app.py # Flask API entry point
├── data/ # Dataset folder (not included in GitHub)
├── model/ # Trained model and scaler
│ ├── fraud_model.pkl
│ └── scaler.pkl
│
├── src/ # ML training and preprocessing scripts
│ ├── detect.py
│ ├── model.py
│ └── preprocess.py
│
├── requirements.txt
└── README.md


---

## Getting Started

###  Prerequisites

- Python 3.8+
- Flask
- Scikit-learn
- Pandas
- Joblib
- Laravel 12+

Install Python dependencies:

```bash install -r requirements.txt
📊 Dataset

This project uses the Credit Card Fraud Detection dataset from Kaggle:

https://www.kaggle.com/datasets/mlg-ulb/creditcardfraud

Note: The dataset is large (>140MB) and is not included in this repository due to GitHub limits. Download it manually and place it inside the data/ folder.

 Running the Flask API

Ensure the dataset and model files exist, then start the API:

python app.py

The API will run at:

http://127.0.0.1:5000

 Testing Predictions

You can test the model using sample scripts:

python test.py

Or send requests manually to:

POST /predict

 Running the Laravel Interface

Start Laravel server:

php artisan serve

Open in browser:

http://127.0.0.1:8000/transactions

Enter transaction features and click Run Analysis to get predictions.

 Important Notes
The Flask API must be running before using the Laravel dashboard
The model expects exactly 30 input features
Feature order must match training data (Time, V1–V28, Amount)
Dataset is excluded due to size constraints