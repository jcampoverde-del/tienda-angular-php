# Sube la tienda al hosting (InfinityFree) por FTP.
#   1) npx ng build
#   2) python subir_hosting.py
# La contraseña se pide al ejecutarlo y no se guarda en ningun sitio.
import ftplib
import getpass
import os
import ssl
import sys

SERVIDOR = "ftpupload.net"
USUARIO = "if0_43484358"
DESTINO = "/htdocs/tienda-angular-php"

RAIZ = os.path.dirname(os.path.abspath(__file__))
ANGULAR = os.path.join(RAIZ, "dist", "tienda-angular-php", "browser")

# No se sube server/conexion (en el hosting ya esta la suya) ni server/sql.
# portada.gif tampoco: la del hosting es distinta de la local.
NO_SUBIR = {"portada.gif"}


def lista_de_archivos():
    """Devuelve [(ruta local, ruta relativa en el hosting)], con index.html al final."""
    archivos = []
    for carpeta in ("rest", "admin", "imagenes"):
        local = os.path.join(RAIZ, "server", carpeta)
        for nombre in sorted(os.listdir(local)):
            ruta = os.path.join(local, nombre)
            if os.path.isfile(ruta):
                archivos.append((ruta, f"server/{carpeta}/{nombre}"))
    for nombre in sorted(os.listdir(ANGULAR), key=lambda n: n == "index.html"):
        ruta = os.path.join(ANGULAR, nombre)
        if os.path.isfile(ruta) and nombre not in NO_SUBIR:
            archivos.append((ruta, nombre))
    return archivos


def main():
    archivos = lista_de_archivos()
    print(f"Se van a subir {len(archivos)} archivos a {DESTINO}")
    if "--ver" in sys.argv:
        for _, remoto in archivos:
            print("  ", remoto)
        return

    clave = getpass.getpass("Contraseña FTP (no se ve al escribirla): ")
    # Conexion cifrada y comprobando el certificado del servidor
    ftp = ftplib.FTP_TLS(context=ssl.create_default_context(), timeout=60)
    try:
        ftp.connect(SERVIDOR, 21)
        ftp.login(USUARIO, clave)
        ftp.prot_p()
        ftp.cwd(DESTINO)
        for i, (local, remoto) in enumerate(archivos, 1):
            with open(local, "rb") as f:
                ftp.storbinary("STOR " + DESTINO + "/" + remoto, f)
            print(f"[{i}/{len(archivos)}] {remoto}")
        ftp.quit()
    except (ftplib.all_errors + (ssl.SSLError,)) as e:
        sys.exit(f"ERROR: {e}")
    print("SUBIDA TERMINADA")


main()
