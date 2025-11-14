import tkinter as tk
from tkinter import messagebox

# Función simulada para guardar
def guardar_datos():
    try:
        nombre = nombre_entry.get()
        cedula = cedula_entry.get()
        tipo_cafe = tipo_entry.get()
        peso = float(peso_entry.get())
        valor_kilo = float(valor_entry.get())

        total = peso * valor_kilo
        total_label.config(text=f"💰 Total: ${total:,.0f}")

        if not nombre or not cedula or not tipo_cafe:
            messagebox.showwarning("Campos vacíos", "Por favor completa todos los campos.")
            return

        messagebox.showinfo("Registro exitoso", f"✅ Datos guardados correctamente.\n\nTotal: ${total:,.0f}")
    except ValueError:
        messagebox.showerror("Error", "El peso o valor por kilo no son válidos.")

# Ventana principal
ventana = tk.Tk()
ventana.title("📦 Comercializadora Café Esperanza")
ventana.geometry("400x450")
ventana.config(bg="#F5F7FA")

# Título
tk.Label(
    ventana, 
    text="☕ REGISTRO DE COMPRAS", 
    font=("Arial", 14, "bold"), 
    bg="#F5F7FA", 
    fg="#0078d7"
).pack(pady=10)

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

tk.Label(frame, text="Peso (kg):", bg="#F5F7FA").grid(row=3, column=0, sticky="w")
peso_entry = tk.Entry(frame, width=30)
peso_entry.grid(row=3, column=1)

tk.Label(frame, text="Valor por kilo ($):", bg="#F5F7FA").grid(row=4, column=0, sticky="w")
valor_entry = tk.Entry(frame, width=30)
valor_entry.grid(row=4, column=1)

# Total
total_label = tk.Label(ventana, text="💰 Total: $0", font=("Arial", 12, "bold"), bg="#F5F7FA", fg="#2E7D32")
total_label.pack(pady=15)

# Botón
tk.Button(
    ventana, 
    text="💾 Guardar Registro", 
    command=guardar_datos, 
    bg="#0078d7", 
    fg="white", 
    width=25, 
    height=2
).pack(pady=10)

# Footer
tk.Label(
    ventana, 
    text="Comercializadora Café Esperanza\ Cauca", 
    bg="#F5F7FA", 
    fg="gray"
).pack(pady=10)

ventana.mainloop()