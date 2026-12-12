
variable "ssh_password" {
  type    = string
  default = "TH3P455W0RD"
}

variable "output_directory" {
  type    = string
  default = "SHOP_OUTPUT_DIR"
}

variable "accelerator" {
  type    = string
  default = "kvm"
}

source "qemu" "suasploitable-shop" {
  iso_url          = "https://cdimage.debian.org/mirror/cdimage/archive/12.14.0/amd64/iso-cd/debian-12.14.0-amd64-netinst.iso"
  iso_checksum     = "adfcbb50782af99d457467f9b38c9e0fb3b1b6e211e0202f099aa58874b3f923"
  output_directory = "${var.output_directory}"
  shutdown_command = "echo '${var.ssh_password}' | sudo -S /sbin/shutdown -hP now"

  disk_size      = "40G"
  format         = "qcow2"
  cpus           = "4"
  memory         = "4096"
  accelerator    = "${var.accelerator}"
  http_directory = "http"
  http_port_min  = "9000"
  http_port_max  = "9010"

  ssh_username = "vagrant"
  ssh_password = "${var.ssh_password}"
  ssh_timeout  = "40m"

  host_port_min = "2000"
  host_port_max = "2010"

  vm_name        = "suasploitable_shop.qcow2"
  net_device     = "virtio-net"
  disk_interface = "virtio"
  boot_wait      = "5s"
  headless       = "true"

  boot_command = [
    "<down><tab>",
    "preseed/url=http://{{ .HTTPIP }}:{{ .HTTPPort }}/suasploitable-exam-preseed.cfg ",
    "language=en locale=de_DE.UTF-8 ",
    "country=DE keymap=de ",
    "hostname=debian domain=example.com ",
    "<enter><wait>"
  ]
}

build {
  sources = ["source.qemu.suasploitable-shop"]

  # Upload the shop randomizer, framework modules and application.
  provisioner "file" {
    sources = [
      "scripts/programs/suasploitable/data_center/python/shop.py",
      "scripts/programs/suasploitable/data_center/python/configuration.py",
      "scripts/programs/suasploitable/data_center/python/environment.py",
      "scripts/programs/suasploitable/data_center/python/gacha.py",
      "scripts/programs/suasploitable/data_center/python/identities.py",
      "scripts/programs/suasploitable/data_center/python/password.py",
      "scripts/programs/suasploitable/data_center/python/webserver.py",

      "files/shop",
      "files/joker.sh",
      "files/ssh-betterdefaultpasslist.txt",
      "files/500-worst-passwords.txt"
    ]

    destination = "/tmp/"
  }

  # Set hostname.
  provisioner "shell" {
    execute_command = "echo 'packer' | sudo -S env {{ .Vars }} {{ .Path }}"
    inline = [
      "hostnamectl set-hostname suaseclab.de"
    ]
  }

  # Install and configure the shop VM.
  provisioner "shell" {
    environment_vars = [
      "DEBIAN_FRONTEND=noninteractive",
      "SSH_PASSWORD=${var.ssh_password}"
    ]

    execute_command = "echo 'packer' | sudo -S env {{ .Vars }} {{ .Path }}"

    scripts = [
      "scripts/autostart.sh",
      "scripts/programs/suasploitable/environment.sh",
      "scripts/programs/suasploitable/data_center/bash/shop.sh",
      "scripts/permissions.sh"
    ]
  }

  # Download the standard lab output files.
  provisioner "file" {
    sources = [
      "/tmp/configuration.json",
      "/tmp/install_script.sh",
      "/tmp/flags.txt"
    ]

    destination = "${var.output_directory}/"
    direction   = "download"
  }
}

packer {
  required_plugins {
    qemu = {
      source  = "github.com/hashicorp/qemu"
      version = ">= 1.0.0"
    }
  }
}
