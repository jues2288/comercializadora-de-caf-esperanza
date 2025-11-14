
import serial
import mysql.connector
import pandas as pd
from datetime import datetime
import os
import threading
import tkinter as tk
from tkinter import messagebox

# -----------------------------------
# CONFIGURACIÓN
# -----------------------------------

PUERTO_BASCULA = "COM3"  # Cambia si tu báscula usa otro puerto
BAUDIOS = 9600

DB_CONFIG = {
    "host": "localhost",
    "user": "root",
    "password": "",
    "database": "inventario_multisede"
}

RUTA_EXCEL = r"C:\Users\MARIO TROCHEZ\Escritorio\base de datos celeste\compras_enero_agosto_2024.xlsx"

# -----------------------------------
# FUNCIONES PRINCIPALES
# -----------------------------------

def registrar_peso(nombre, cedula, tipo_cafe, peso, valor_kilo):
    """Guarda los datos en MySQL y Excel"""
    fecha = datetime.now().strftime("%Y-%m-%d %H:%M:%S")
    valor_total = peso * valor_kilo

    # Guardar en MySQL
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        cursor = conn.cursor()
        cursor.execute("""
            INSERT INTO compras_cafe (nombre, cedula, tipo_cafe, peso, valor_kilo, valor_total, fecha)
            VALUES (%s, %s, %s, %s, %s, %s, %s)
        """, (nombre, cedula, tipo_cafe, peso, valor_kilo, valor_total, fecha))
        conn.commit()
        cursor.close()
        conn.close()
        print("✅ Registro guardado en MySQL")
    except Exception as e:
        print("⚠️ Error al guardar en MySQL:", e)

    # Guardar en Excel
    try:
        if os.path.exists(RUTA_EXCEL):
            df = pd.read_excel(RUTA_EXCEL)
        else:
            df = pd.DataFrame(columns=["Nombre", "Cédula", "Tipo de Café", "Peso (kg)", "Valor Kilo", "Valor Total", "Fecha"])

        nuevo = pd.DataFrame({
            "Nombre": [nombre],
            "Cédula": [cedula],
            "Tipo de Café": [tipo_cafe],
            "Peso (kg)": [peso],
            "Valor Kilo": [valor_kilo],
            "Valor Total": [valor_total],
            "Fecha": [fecha]
        })

        df = pd.concat([df, nuevo], ignore_index=True)
        df.to_excel(RUTA_EXCEL, index=False)
        print("✅ Registro guardado en Excel")

    except Exception as e:
        print("⚠️ Error al guardar en Excel:", e)


def leer_bascula():
    """Lee el peso desde la báscula en un hilo separado"""
    try:
        with serial.Serial(PUERTO_BASCULA, BAUDIOS, timeout=1) as bascula:
            while True:
                linea = bascula.readline().decode().strip()
                if linea:
                    peso_var.set(linea)
    except Exception as e:
        peso_var.set("Error")
        print("⚠️ No se pudo conectar a la báscula:", e)


def guardar_datos():
    """Guarda los datos cuando se presiona el botón"""
    try:
        nombre = nombre_entry.get()
        cedula = cedula_entry.get()
        tipo_cafe = tipo_entry.get()
        peso = float(peso_var.get())
        valor_kilo = float(valor_entry.get())

        if not nombre or not cedula or not tipo_cafe:
            messagebox.showwarning("Campos vacíos", "Por favor completa todos los campos.")
            return

        registrar_peso(nombre, cedula, tipo_cafe, peso, valor_kilo)
        messagebox.showinfo("Registro exitoso", "✅ Datos guardados correctamente.")
    except ValueError:
        messagebox.showerror("Error", "El peso o valor por kilo no son válidos.")
    except Exception as e:
        messagebox.showerror("Error inesperado", str(e))

# -----------------------------------
# INTERFAZ GRÁFICA (Tkinter)
# -----------------------------------

ventana = tk.Tk()
ventana.title("📦 Comercializadora Café Esperanza")
ventana.geometry("400x450")
ventana.config(bg="#F5F7FA")

tk.Label(ventana, text="☕ REGISTRO DE COMPRAS", font=("Arial", 14, "bold"), bg="#F5F7FA", fg="#0078d7").pack(pady=10)

frame = tk.Frame(ventana, bg="#F5F7FA")
frame.pack(pady=10)

# Campos
tk.Label(frame, text="Nombre:", bg="#F5F7FA").grid(row=0, column=0, sticky="w")
nombre_entry = tk.Entry(frame, width=30)
nombre_entry.grid(row=0, column=1)

tk.Label(frame, text="Cédula:", bg="#F5F7FA").grid(row=1, column=0, sticky="w")
cedula_entry = tk.Entry(frame, width=30)
cedula_entry.grid(row=1, column=1)

tk.Label(frame, text="Tipo de café:", bg="#F5F7FA").grid(row=2, column=0, sticky="w")
tipo_entry = tk.Entry(frame, width=30)
tipo_entry.grid(row=2, column=1)

tk.Label(frame, text="Peso leído (kg):", bg="#F5F7FA").grid(row=3, column=0, sticky="w")
peso_var = tk.StringVar()
peso_label = tk.Label(frame, textvariable=peso_var, width=28, bg="white", relief="sunken")
peso_label.grid(row=3, column=1)

tk.Label(frame, text="Valor por kilo ($):", bg="#F5F7FA").grid(row=4, column=0, sticky="w")
valor_entry = tk.Entry(frame, width=30)
valor_entry.grid(row=4, column=1)

# Botón guardar
tk.Button(ventana, text="💾 Guardar Registro", command=guardar_datos, bg="#0078d7", fg="white", width=25, height=2).pack(pady=20)

# Footer
tk.Label(ventana, text="Comercializadora Café Esperanza\ Cauca", bg="#F5F7FA", fg="gray").pack(pady=10)

# Hilo para leer báscula
threading.Thread(target=leer_bascula, daemon=True).start()

ventana.mainloop()