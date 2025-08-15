#!/bin/bash
set -e

# Variables
ODOO_USER=odoo
ODOO_HOME=/opt/odoo
ODOO_VERSION=17.0
POSTGRES_PASS=TuPasswordPostgresAqui
ODOO_ADMIN_PASS=TuAdminPasswordAqui

echo "Actualizando sistema..."
sudo apt update && sudo apt upgrade -y

echo "Instalando dependencias del sistema..."
sudo apt install -y python3-pip python3-venv build-essential wget git python3-dev \
 libxslt-dev libzip-dev libldap2-dev libsasl2-dev libssl-dev libjpeg-dev zlib1g-dev \
 libpq-dev libxml2-dev libffi-dev postgresql postgresql-contrib

echo "Creando usuario sistema para Odoo..."
if id -u $ODOO_USER >/dev/null 2>&1; then
    echo "Usuario $ODOO_USER ya existe."
else
    sudo adduser --system --home=$ODOO_HOME --group $ODOO_USER
fi

echo "Configurando PostgreSQL..."
sudo -u postgres psql -c "CREATE USER $ODOO_USER WITH CREATEDB PASSWORD '$POSTGRES_PASS';" || echo "Usuario PostgreSQL ya existe."

echo "Clonando Odoo $ODOO_VERSION..."
sudo rm -rf $ODOO_HOME/odoo
sudo git clone --depth 1 --branch $ODOO_VERSION https://github.com/odoo/odoo.git $ODOO_HOME/odoo
sudo chown -R $ODOO_USER:$ODOO_USER $ODOO_HOME

echo "Creando y activando virtualenv..."
sudo -u $ODOO_USER python3 -m venv $ODOO_HOME/odoo-venv
sudo -u $ODOO_USER $ODOO_HOME/odoo-venv/bin/pip install --upgrade pip
sudo -u $ODOO_USER $ODOO_HOME/odoo-venv/bin/pip install -r $ODOO_HOME/odoo/requirements.txt

echo "Creando archivo de configuración..."
sudo tee /etc/odoo.conf > /dev/null <<EOF
[options]
admin_passwd = $ODOO_ADMIN_PASS
db_user = $ODOO_USER
db_password = $POSTGRES_PASS
addons_path = $ODOO_HOME/odoo/addons
logfile = /var/log/odoo/odoo.log
EOF

sudo mkdir -p /var/log/odoo
sudo chown $ODOO_USER:$ODOO_USER /var/log/odoo

echo "Creando servicio systemd para Odoo..."
sudo tee /etc/systemd/system/odoo.service > /dev/null <<EOF
[Unit]
Description=Odoo
After=network.target

[Service]
User=$ODOO_USER
Group=$ODOO_USER
ExecStart=$ODOO_HOME/odoo-venv/bin/python $ODOO_HOME/odoo/odoo-bin -c /etc/odoo.conf

[Install]
WantedBy=multi-user.target
EOF

echo "Recargando systemd, habilitando y arrancando servicio..."
sudo systemctl daemon-reload
sudo systemctl enable --now odoo

echo "¡Instalación completada!"
echo "Abre http://TU_IP:8069 en tu navegador"
echo "Usuario administrador: admin"
echo "Contraseña admin: $ODOO_ADMIN_PASS"
