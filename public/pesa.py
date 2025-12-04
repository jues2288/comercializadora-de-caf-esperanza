import serial
import mysql.connector
import pandas as pd
from datetime import datetime
import os
import threading
import tkinter as tk
from tkinter import messagebox, ttk
import webbrowser

# -----------------------------------
# CONFIGURACIÓN
# -----------------------------------

PUERTO_BASCULA = "COM3"
BAUDIOS = 9600

DB_CONFIG = {
    "host": "localhost",
    "user": "root",
    "password": "",
    "database": "inventario_multisede"
}

# Lista temporal de productos antes de guardar
productos = []

# -----------------------------------
# FUNCIONES
# -----------------------------------

def agregar_producto():
    try:
        tipo_cafe = tipo_var.get()
        peso = float(peso_var.get())
        valor_kilo = float(valor_entry.get())
        valor_total = peso * valor_kilo

        productos.append({
            "tipo": tipo_cafe,
            "peso": peso,
            "valor_kilo": valor_kilo,
            "valor_total": valor_total
        })

        tabla.insert("", "end", values=(tipo_cafe, peso, valor_kilo, valor_total))

        peso_var.set("")
        valor_entry.delete(0, tk.END)

    except:
        messagebox.showerror("Error", "Revisa los datos antes de agregar.")


def finalizar_compra():
    try:
        nombre = nombre_entry.get()
        apellido = apellido_entry.get()
        cedula = cedula_entry.get()

        if not nombre or not apellido or not cedula:
            messagebox.showwarning("Campos vacíos", "Complete los datos del cliente.")
            return

        if len(productos) == 0:
            messagebox.showwarning("Sin productos", "Agregue al menos un producto.")
            return

        conn = mysql.connector.connect(**DB_CONFIG)
        cursor = conn.cursor()

        for item in productos:
            cursor.execute("""
                INSERT INTO compras_cafe (nombre, apellido, cedula, tipo_cafe, peso, valor_kilo, valor_total, fecha)
                VALUES (%s, %s, %s, %s, %s, %s, %s, NOW())
            """, (nombre, apellido, cedula, item["tipo"], item["peso"], item["valor_kilo"], item["valor_total"]))

        conn.commit()
        cursor.close()
        conn.close()

        messagebox.showinfo("✔ Compra registrada", "Los productos fueron guardados correctamente.")

        productos.clear()
        tabla.delete(*tabla.get_children())

        url = f"http://localhost/inventario_multisede/public/admin/ticket_compra.php?cedula={cedula}"
        webbrowser.open(url)

    except Exception as e:
        messagebox.showerror("Error", str(e))


def leer_bascula():
    try:
        with serial.Serial(PUERTO_BASCULA, BAUDIOS, timeout=1) as bascula:
            while True:
                linea = bascula.readline().decode().strip()
                if linea:
                    peso_var.set(linea)
    except:
        peso_var.set("Error")


# -----------------------------------
# INTERFAZ GRÁFICA
# -----------------------------------

ventana = tk.Tk()
ventana.title("📦 Comercializadora Café Esperanza")
ventana.geometry("600x700")
ventana.config(bg="#E9ECF1")

# --- TÍTULO ---
tk.Label(
    ventana,
    text="☕ REGISTRO DE COMPRA",
    font=("Calibri", 20, "bold"),
    bg="#E9ECF1",
    fg="#2B5C8A"
).pack(pady=20)

# --- CONTENEDOR CLIENTE ---
frame_cliente = tk.LabelFrame(ventana, text="Datos del Cliente", bg="white", font=("Calibri", 12, "bold"))
frame_cliente.pack(padx=20, pady=10, fill="both")

PADX, PADY = 15, 10

tk.Label(frame_cliente, text="Nombre:", bg="white").grid(row=0, column=0, sticky="w", padx=PADX, pady=PADY)
nombre_entry = tk.Entry(frame_cliente, width=30)
nombre_entry.grid(row=0, column=1)

tk.Label(frame_cliente, text="Apellido:", bg="white").grid(row=1, column=0, sticky="w", padx=PADX, pady=PADY)
apellido_entry = tk.Entry(frame_cliente, width=30)
apellido_entry.grid(row=1, column=1)

tk.Label(frame_cliente, text="Cédula:", bg="white").grid(row=2, column=0, sticky="w", padx=PADX, pady=PADY)
cedula_entry = tk.Entry(frame_cliente, width=30)
cedula_entry.grid(row=2, column=1)

# --- CONTENEDOR PRODUCTOS ---
frame_producto = tk.LabelFrame(ventana, text="Agregar Producto", bg="white", font=("Calibri", 12, "bold"))
frame_producto.pack(padx=20, pady=10, fill="both")

tk.Label(frame_producto, text="Tipo de café:", bg="white").grid(row=0, column=0, padx=PADX, pady=PADY)
tipo_var = tk.StringVar()
tipo_var.set("R")
opciones = ["R", "P1", "St1", "St2", "Cacao"]
tipo_dropdown = tk.OptionMenu(frame_producto, tipo_var, *opciones)
tipo_dropdown.config(width=20)
tipo_dropdown.grid(row=0, column=1)

tk.Label(frame_producto, text="Peso leído (kg):", bg="white").grid(row=1, column=0, padx=PADX, pady=PADY)
peso_var = tk.StringVar()
peso_label = tk.Label(frame_producto, textvariable=peso_var, width=22, bg="#F5F5F5", relief="sunken")
peso_label.grid(row=1, column=1)

tk.Label(frame_producto, text="Valor por kilo ($):", bg="white").grid(row=2, column=0, padx=PADX, pady=PADY)
valor_entry = tk.Entry(frame_producto, width=25)
valor_entry.grid(row=2, column=1)

tk.Button(
    frame_producto,
    text="➕ Agregar Producto",
    command=agregar_producto,
    bg="#2B5C8A",
    fg="white",
    font=("Calibri", 12, "bold"),
    width=20
).grid(row=3, column=0, columnspan=2, pady=15)

# --- TABLA DE PRODUCTOS ---
frame_tabla = tk.LabelFrame(ventana, text="Productos Registrados", bg="white", font=("Calibri", 12, "bold"))
frame_tabla.pack(padx=20, pady=10, fill="both")

columnas = ("Tipo", "Peso", "Valor Kilo", "Total")
tabla = ttk.Treeview(frame_tabla, columns=columnas, show="headings", height=8)

for col in columnas:
    tabla.heading(col, text=col)
    tabla.column(col, width=120)

tabla.pack(fill="both", padx=10, pady=10)

# --- BOTÓN FINALIZAR ---
tk.Button(
    ventana,
    text="💾 Finalizar Compra",
    command=finalizar_compra,
    bg="#1E802F",
    fg="white",
    font=("Calibri", 16, "bold"),
    width=25,
    height=2
).pack(pady=20)

threading.Thread(target=leer_bascula, daemon=True).start()
ventana.mainloop()
