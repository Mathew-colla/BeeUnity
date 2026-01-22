"""
Data visualization script for BeeUnity
Generates comprehensive visualizations for hive data analysis
"""

import os
import sys
import json
import numpy as np
import pandas as pd
import matplotlib.pyplot as plt
import seaborn as sns
from datetime import datetime

def load_data(data_file):
    """Load hive data from JSON file"""
    with open(data_file, 'r') as f:
        data = json.load(f)
    
    df = pd.DataFrame(data)
    if 'date_recorded' in df.columns:
        df['date_recorded'] = pd.to_datetime(df['date_recorded'])
    
    return df

def create_time_series_plot(df, output_dir):
    """Create time series plots for weather and NDVI data"""
    fig, axes = plt.subplots(3, 1, figsize=(14, 10))
    
    # Temperature plot
    if 'temperature_avg' in df.columns:
        axes[0].plot(df['date_recorded'], df['temperature_avg'], label='Avg Temp', color='red')
        axes[0].fill_between(df['date_recorded'], df['temperature_min'], df['temperature_max'], alpha=0.3)
        axes[0].set_ylabel('Temperature (°C)')
        axes[0].set_title('Temperature Trends')
        axes[0].legend()
        axes[0].grid(True, alpha=0.3)
    
    # NDVI plot
    if 'ndvi_value' in df.columns:
        axes[1].plot(df['date_recorded'], df['ndvi_value'], label='NDVI', color='green')
        axes[1].set_ylabel('NDVI')
        axes[1].set_title('Vegetation Index (NDVI)')
        axes[1].legend()
        axes[1].grid(True, alpha=0.3)
    
    # Precipitation plot
    if 'precipitation' in df.columns:
        axes[2].bar(df['date_recorded'], df['precipitation'], label='Precipitation', color='blue', alpha=0.6)
        axes[2].set_ylabel('Precipitation (mm)')
        axes[2].set_xlabel('Date')
        axes[2].set_title('Rainfall')
        axes[2].legend()
        axes[2].grid(True, alpha=0.3)
    
    plt.tight_layout()
    plt.savefig(os.path.join(output_dir, 'time_series_analysis.png'), dpi=300, bbox_inches='tight')
    print(f"Time series plot saved")

def create_correlation_heatmap(df, output_dir):
    """Create correlation heatmap"""
    numeric_cols = df.select_dtypes(include=[np.number]).columns
    correlation = df[numeric_cols].corr()
    
    plt.figure(figsize=(12, 10))
    sns.heatmap(correlation, annot=True, fmt='.2f', cmap='coolwarm', center=0, 
                square=True, linewidths=1, cbar_kws={"shrink": 0.8})
    plt.title('Correlation Heatmap of Environmental Factors')
    plt.tight_layout()
    plt.savefig(os.path.join(output_dir, 'correlation_heatmap.png'), dpi=300, bbox_inches='tight')
    print(f"Correlation heatmap saved")

def create_scatter_plots(df, output_dir):
    """Create scatter plots for key relationships"""
    fig, axes = plt.subplots(2, 2, figsize=(14, 10))
    
    # Temperature vs NDVI
    if 'temperature_avg' in df.columns and 'ndvi_value' in df.columns:
        axes[0, 0].scatter(df['temperature_avg'], df['ndvi_value'], alpha=0.5)
        axes[0, 0].set_xlabel('Temperature (°C)')
        axes[0, 0].set_ylabel('NDVI')
        axes[0, 0].set_title('Temperature vs Vegetation')
        
    # Precipitation vs NDVI
    if 'precipitation' in df.columns and 'ndvi_value' in df.columns:
        axes[0, 1].scatter(df['precipitation'], df['ndvi_value'], alpha=0.5, color='blue')
        axes[0, 1].set_xlabel('Precipitation (mm)')
        axes[0, 1].set_ylabel('NDVI')
        axes[0, 1].set_title('Rainfall vs Vegetation')
    
    # Humidity vs Temperature
    if 'humidity' in df.columns and 'temperature_avg' in df.columns:
        axes[1, 0].scatter(df['humidity'], df['temperature_avg'], alpha=0.5, color='orange')
        axes[1, 0].set_xlabel('Humidity (%)')
        axes[1, 0].set_ylabel('Temperature (°C)')
        axes[1, 0].set_title('Humidity vs Temperature')
    
    # Solar radiation vs NDVI
    if 'solar_radiation' in df.columns and 'ndvi_value' in df.columns:
        axes[1, 1].scatter(df['solar_radiation'], df['ndvi_value'], alpha=0.5, color='gold')
        axes[1, 1].set_xlabel('Solar Radiation')
        axes[1, 1].set_ylabel('NDVI')
        axes[1, 1].set_title('Solar Radiation vs Vegetation')
    
    plt.tight_layout()
    plt.savefig(os.path.join(output_dir, 'scatter_plots.png'), dpi=300, bbox_inches='tight')
    print(f"Scatter plots saved")

def create_seasonal_analysis(df, output_dir):
    """Create seasonal analysis plots"""
    if 'date_recorded' not in df.columns:
        return
    
    df['month'] = df['date_recorded'].dt.month
    df['season'] = df['month'].apply(lambda x: 
        'Long Rains' if 3 <= x <= 5 else 
        'Short Rains' if 10 <= x <= 12 else 
        'Dry Season'
    )
    
    fig, axes = plt.subplots(2, 2, figsize=(14, 10))
    
    # Temperature by season
    if 'temperature_avg' in df.columns:
        df.boxplot(column='temperature_avg', by='season', ax=axes[0, 0])
        axes[0, 0].set_title('Temperature by Season')
        axes[0, 0].set_xlabel('Season')
        axes[0, 0].set_ylabel('Temperature (°C)')
    
    # NDVI by season
    if 'ndvi_value' in df.columns:
        df.boxplot(column='ndvi_value', by='season', ax=axes[0, 1])
        axes[0, 1].set_title('NDVI by Season')
        axes[0, 1].set_xlabel('Season')
        axes[0, 1].set_ylabel('NDVI')
    
    # Precipitation by season
    if 'precipitation' in df.columns:
        seasonal_precip = df.groupby('season')['precipitation'].sum()
        seasonal_precip.plot(kind='bar', ax=axes[1, 0], color=['#ff7f0e', '#2ca02c', '#1f77b4'])
        axes[1, 0].set_title('Total Precipitation by Season')
        axes[1, 0].set_xlabel('Season')
        axes[1, 0].set_ylabel('Total Precipitation (mm)')
        axes[1, 0].tick_params(axis='x', rotation=45)
    
    # Monthly trends
    if 'ndvi_value' in df.columns:
        monthly_ndvi = df.groupby('month')['ndvi_value'].mean()
        monthly_ndvi.plot(kind='line', ax=axes[1, 1], marker='o', color='green')
        axes[1, 1].set_title('Average NDVI by Month')
        axes[1, 1].set_xlabel('Month')
        axes[1, 1].set_ylabel('Average NDVI')
        axes[1, 1].grid(True, alpha=0.3)
    
    plt.suptitle('')
    plt.tight_layout()
    plt.savefig(os.path.join(output_dir, 'seasonal_analysis.png'), dpi=300, bbox_inches='tight')
    print(f"Seasonal analysis saved")

def generate_summary_stats(df, output_dir):
    """Generate and save summary statistics"""
    summary = df.describe()
    
    with open(os.path.join(output_dir, 'summary_statistics.txt'), 'w') as f:
        f.write("BeeUnity Data Summary Statistics\n")
        f.write("=" * 50 + "\n\n")
        f.write(summary.to_string())
        f.write("\n\n")
        
        if 'date_recorded' in df.columns:
            f.write(f"Date Range: {df['date_recorded'].min()} to {df['date_recorded'].max()}\n")
            f.write(f"Total Days: {len(df)}\n")
        
        f.write("\nData Completeness:\n")
        for col in df.columns:
            completeness = (df[col].notna().sum() / len(df)) * 100
            f.write(f"{col}: {completeness:.1f}%\n")
    
    print(f"Summary statistics saved")

def main():
    if len(sys.argv) < 2:
        print("Usage: python visualize_data.py <data_file.json>")
        sys.exit(1)
    
    data_file = sys.argv[1]
    
    if not os.path.exists(data_file):
        print(f"Error: File {data_file} not found")
        sys.exit(1)
    
    # Create output directory
    output_dir = os.path.join(os.path.dirname(data_file), 'visualizations')
    os.makedirs(output_dir, exist_ok=True)
    
    print("Loading data...")
    df = load_data(data_file)
    print(f"Loaded {len(df)} records")
    
    print("\nGenerating visualizations...")
    
    # Set style
    sns.set_style("whitegrid")
    plt.rcParams['figure.figsize'] = (12, 8)
    
    # Generate plots
    create_time_series_plot(df, output_dir)
    create_correlation_heatmap(df, output_dir)
    create_scatter_plots(df, output_dir)
    create_seasonal_analysis(df, output_dir)
    generate_summary_stats(df, output_dir)
    
    print(f"\nAll visualizations saved to: {output_dir}")
    print("Complete!")

if __name__ == '__main__':
    main()
