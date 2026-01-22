"""
BeeUnity - Colonization Prediction Model Training Script
Uses TensorFlow/Keras to train a deep learning model for predicting optimal colonization times
"""

import os
import sys
import json
import numpy as np
import tensorflow as tf
from tensorflow import keras
from tensorflow.keras import layers
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler
import matplotlib.pyplot as plt

def load_training_data(data_file):
    """Load and prepare training data"""
    with open(data_file, 'r') as f:
        data = json.load(f)
    
    features = np.array([d['features'] for d in data])
    labels = np.array([d['label'] for d in data])
    
    return features, labels

def create_model(input_shape):
    """Create deep learning model for colonization prediction"""
    model = keras.Sequential([
        layers.Dense(128, activation='relu', input_shape=(input_shape,)),
        layers.BatchNormalization(),
        layers.Dropout(0.3),
        
        layers.Dense(64, activation='relu'),
        layers.BatchNormalization(),
        layers.Dropout(0.3),
        
        layers.Dense(32, activation='relu'),
        layers.Dropout(0.2),
        
        layers.Dense(16, activation='relu'),
        
        layers.Dense(1, activation='sigmoid')  # Output: 0-1 probability
    ])
    
    model.compile(
        optimizer=keras.optimizers.Adam(learning_rate=0.001),
        loss='mse',
        metrics=['mae', 'mse']
    )
    
    return model

def main():
    if len(sys.argv) < 2:
        print("ERROR: No data file provided")
        sys.exit(1)
    
    data_file = sys.argv[1]
    
    try:
        # Load data
        print("Loading training data...")
        features, labels = load_training_data(data_file)
        
        print(f"Loaded {len(features)} training samples")
        print(f"Feature shape: {features.shape}")
        
        # Split data
        X_train, X_test, y_train, y_test = train_test_split(
            features, labels, test_size=0.2, random_state=42
        )
        
        # Normalize features
        print("Normalizing features...")
        scaler = StandardScaler()
        X_train_scaled = scaler.fit_transform(X_train)
        X_test_scaled = scaler.transform(X_test)
        
        # Create model
        print("Creating model...")
        model = create_model(X_train.shape[1])
        model.summary()
        
        # Callbacks
        early_stopping = keras.callbacks.EarlyStopping(
            monitor='val_loss',
            patience=15,
            restore_best_weights=True
        )
        
        reduce_lr = keras.callbacks.ReduceLROnPlateau(
            monitor='val_loss',
            factor=0.5,
            patience=5,
            min_lr=0.00001
        )
        
        # Train model
        print("Training model...")
        history = model.fit(
            X_train_scaled, y_train,
            validation_data=(X_test_scaled, y_test),
            epochs=100,
            batch_size=32,
            callbacks=[early_stopping, reduce_lr],
            verbose=1
        )
        
        # Evaluate
        print("\nEvaluating model...")
        test_loss, test_mae, test_mse = model.evaluate(X_test_scaled, y_test, verbose=0)
        print(f"Test MAE: {test_mae:.4f}")
        print(f"Test MSE: {test_mse:.4f}")
        
        # Save model
        model_dir = os.path.dirname(data_file)
        model_path = os.path.join(model_dir, 'colonization_model.h5')
        model.save(model_path)
        print(f"\nModel saved to: {model_path}")
        
        # Save scaler parameters
        scaler_params = {
            'mean': scaler.mean_.tolist(),
            'scale': scaler.scale_.tolist()
        }
        scaler_path = os.path.join(model_dir, 'colonization_scaler.json')
        with open(scaler_path, 'w') as f:
            json.dump(scaler_params, f)
        
        # Convert to TensorFlow.js format for browser use
        tfjs_path = os.path.join(model_dir, 'colonization_tfjs')
        import tensorflowjs as tfjs
        tfjs.converters.save_keras_model(model, tfjs_path)
        print(f"TensorFlow.js model saved to: {tfjs_path}")
        
        print("\nTraining completed successfully!")
        
    except Exception as e:
        print(f"ERROR: {str(e)}")
        import traceback
        traceback.print_exc()
        sys.exit(1)

if __name__ == '__main__':
    main()
