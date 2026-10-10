FROM postgres:16-bookworm

ARG WALG_VERSION=v3.0.7
RUN apt-get update \
 && apt-get install -y --no-install-recommends curl ca-certificates jq \
 && rm -rf /var/lib/apt/lists/* \
 && curl -fsSL -o /tmp/walg.tgz \
      "https://github.com/wal-g/wal-g/releases/download/${WALG_VERSION}/wal-g-pg-ubuntu-22.04-amd64.tar.gz" \
 && mkdir /tmp/walg && tar -xzf /tmp/walg.tgz -C /tmp/walg \
 && find /tmp/walg -type f -name 'wal-g*' -exec mv {} /usr/local/bin/wal-g \; \
 && chmod 755 /usr/local/bin/wal-g && rm -rf /tmp/walg /tmp/walg.tgz \
 && wal-g --version

COPY bin/ /usr/local/bin/
COPY initdb/ /docker-entrypoint-initdb.d/
RUN chmod 755 /usr/local/bin/pg-* /docker-entrypoint-initdb.d/*.sh

ENTRYPOINT ["/usr/local/bin/pg-start"]
