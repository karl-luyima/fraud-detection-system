# Fraud Detection System

This is a fraud detection system built with Python and Laravel. It allows users to predict whether a transaction is fraudulent or normal using a trained machine learning model. The Laravel UI communicates with a Flask API that serves the model.

---

## Features

- Web interface to input transaction features.
- Machine learning model predicts fraud or normal transactions.
- Python backend handles data preprocessing, model loading, and prediction.
- Example transactions included for testing.

---

## Folder Structure
# Fraud Detection System

This is a fraud detection system built with Python and Laravel. It allows users to predict whether a transaction is fraudulent or normal using a trained machine learning model. The Laravel UI communicates with a Flask API that serves the model.

---

## Features

- Web interface to input transaction features.
- Machine learning model predicts fraud or normal transactions.
- Python backend handles data preprocessing, model loading, and prediction.
- Example transactions included for testing.

---

## Folder Structure
# Fraud Detection System

This is a fraud detection system built with Python and Laravel. It allows users to predict whether a transaction is fraudulent or normal using a trained machine learning model. The Laravel UI communicates with a Flask API that serves the model.

---

## Features

- Web interface to input transaction features.
- Machine learning model predicts fraud or normal transactions.
- Python backend handles data preprocessing, model loading, and prediction.
- Example transactions included for testing.

---

## Folder Structure
# Fraud Detection System

This is a fraud detection system built with Python and Laravel. It allows users to predict whether a transaction is fraudulent or normal using a trained machine learning model. The Laravel UI communicates with a Flask API that serves the model.

---

## Features

- Web interface to input transaction features.
- Machine learning model predicts fraud or normal transactions.
- Python backend handles data preprocessing, model loading, and prediction.
- Example transactions included for testing.

---

## Folder Structure
fraud-detection-system/
│
├─ app.py # Flask API entry point
├─ data/ # Dataset folder (not pushed to GitHub due to size)
├─ model/ # Saved model and scaler
│ ├─ fraud_model.pkl
│ └─ scaler.pkl
├─ src/ # Python scripts
│ ├─ detect.py
│ ├─ model.py
│ └─ preprocess.py
├─ test.py # Test script for predictions



---

## Getting Started

### Prerequisites

- Python 3.8+  
- Flask  
- Scikit-learn  
- Pandas  
- Joblib  
- Laravel 12+ (for the web interface)  

Install Python dependencies:

```bash
pip install -r requirements.txt


Dataset

The original dataset used is the Credit Card Fraud Detection dataset from Kaggle(https://www.kaggle.com/datasets/mlg-ulb/creditcardfraud)
.

Note: The dataset is large (>140 MB) and is not included in this repository due to GitHub file size limits. You need to download it manually and place it in the data/ folder.

Running the Flask API
Make sure your dataset is in data/creditcard.csv.
Start the Flask API:
python app.py

It will start the server on http://127.0.0.1:5000.


Testing Predictions

Run test.py to check example normal and fraud predictions:

python test.py


Testing Predictions

Run test.py to check example normal and fraud predictions:

python test.py
Running the Laravel Web Interface
Start your Laravel server:
php artisan serve
Navigate to:
http://127.0.0.1:8000/transactions
Enter transaction features and click Run Analysis to get predictions.
Notes
Make sure the Flask API is running before submitting predictions from Laravel.
The system uses 30 features from the dataset, matching the trained model.
If you encounter large file issues, consider using Git LFS for dataset management.