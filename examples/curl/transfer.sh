#!/usr/bin/env bash
set -euo pipefail
[[ "${ALLOW_MUTATION:-}" == yes ]] || { echo "Set ALLOW_MUTATION=yes only after verifying test mode"; exit 1; }
curl --user "${UPSTREAMOS_USERNAME:?}:${UPSTREAMOS_PASSWORD:?}" \
  --data-urlencode 'endpoint=domains' \
  --data-urlencode 'action=transfer' \
  --data-urlencode "domain=${UPSTREAMOS_DOMAIN:?}" \
  --data-urlencode "eppkey=${UPSTREAMOS_EPPKEY:-}" \
  --data-urlencode 'testmode=true' \
  https://za.proactiveisp.com/api/
