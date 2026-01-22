"""
BeeUnity - Yield Prediction Model Training Script
Regression model for predicting honey yield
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
    """Create regression model for yield prediction"""
    model = keras.Sequential([
        layers.Dense(256, activation='relu', input_shape=(input_shape,)),
        layers.BatchNormalization(),
        layers.Dropout(0.3),
        
        layers.Dense(128, activation='relu'),
        layers.BatchNormalization(),
        layers.Dropout(0.3),
        
        layers.Dense(64, activation='relu'),
        layers.Dropout(0.2),
        
        layers.Dense(32, activation='relu'),
        layers.Dropout(0.2),
        
        layers.Dense(16, activation='relu'),
        
        layers.Dense(1, activation='linear')  # Linear output for regression
    ])
    
    model.compile(
        optimizer=keras.optimizers.Adam(learning_rate=0.001),
        loss='mse',
        metrics=['mae', 'mse', keras.metrics.RootMeanSquaredError()]
    )
    
    return model

def plot_training_history(history, save_path):
    """Plot and save training history"""
    fig, (ax1, ax2) = plt.subplots(1, 2, figsize=(12, 4))
    
    # Loss plot
    ax1.plot(history.history['loss'], label='Training Loss')
    ax1.plot(history.history['val_loss'], label='Validation Loss')
    ax1.set_xlabel('Epoch')
    ax1.set_ylabel('Loss (MSE)')
    ax1.set_title('Model Loss')
    ax1.legend()
    ax1.grid(True)
    
    # MAE plot
    ax2.plot(history.history['mae'], label='Training MAE')
    ax2.plot(history.history['val_mae'], label='Validation MAE')
    ax2.set_xlabel('Epoch')
    ax2.set_ylabel('MAE')
    ax2.set_title('Model MAE')
    ax2.legend()
    ax2.grid(True)
    
    plt.tight_layout()
    plt.savefig(save_path)
    print(f"Training history plot saved to: {save_path}")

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
        print(f"Yield range: {labels.min():.2f} - {labels.max():.2f} kg")
        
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
            patience=20,
            restore_best_weights=True
        )
        
        reduce_lr = keras.callbacks.ReduceLROnPlateau(
            monitor='val_loss',
            factor=0.5,
            patience=7,
            min_lr=0.00001
        )
        
        model_checkpoint = keras.callbacks.ModelCheckpoint(
            os.path.join(os.path.dirname(data_file), 'yield_model_best.h5'),
            monitor='val_loss',
            save_best_only=True
        )
        
        # Train model
        print("Training model...")
        history = model.fit(
            X_train_scaled, y_train,
            validation_data=(X_test_scaled, y_test),
            epochs=150,
            batch_size=32,
            callbacks=[early_stopping, reduce_lr, model_checkpoint],
            verbose=1
        )
        
        # Evaluate
        print("\nEvaluating model...")
        test_results = model.evaluate(X_test_scaled, y_test, verbose=0)
        print(f"Test Loss (MSE): {test_results[0]:.4f}")
        print(f"Test MAE: {test_results[1]:.4f} kg")
        print(f"Test RMSE: {test_results[3]:.4f} kg")
        
        # Make predictions on test set
        predictions = model.predict(X_test_scaled)
        
        # Calculate R² score
        ss_res = np.sum((y_test - predictions.flatten()) ** 2)
        ss_tot = np.sum((y_test - np.mean(y_test)) ** 2)
        r2_score = 1 - (ss_res / ss_tot)
        print(f"R² Score: {r2_score:.4f}")
        
        # Save model
        model_dir = os.path.dirname(data_file)
        model_path = os.path.join(model_dir, 'yield_model.h5')
        model.save(model_path)
        print(f"\nModel saved to: {model_path}")
        
        # Save scaler parameters
        scaler_params = {
            'mean': scaler.mean_.tolist(),
            'scale': scaler.scale_.tolist()
        }
        scaler_path = os.path.join(model_dir, 'yield_scaler.json')
        with open(scaler_path, 'w') as f:
            json.dump(scaler_params, f)
        
        # Save training history plot
        plot_path = os.path.join(model_dir, 'yield_training_history.png')
        plot_training_history(history, plot_path)
        
        # Save model metadata
        metadata = {
            'model_version': '1.0',
            'trained_date': str(np.datetime64('now')),
            'samples_count': len(features),
            'test_mae': float(test_results[1]),
            'test_rmse': float(test_results[3]),
            'r2_score': float(r2_score),
            'feature_count': X_train.shape[1]
        }
        metadata_path = os.path.join(model_dir, 'yield_model_metadata.json')
        with open(metadata_path, 'w') as f:
            json.dump(metadata, f, indent=2)
        
        print("\nTraining completed successfully!")
        
    except Exception as e:
        print(f"ERROR: {str(e)}")
        import traceback
        traceback.print_exc()
        sys.exit(1)

if __name__ == '__main__':
    main()
