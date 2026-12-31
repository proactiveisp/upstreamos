#!/usr/bin/env bash
set -euo pipefail
curl --user "${UPSTREAMOS_USERNAME:?}:${UPSTREAMOS_PASSWORD:?}" \
  --data-urlencode 'endpoint=domains' \
  --data-urlencode 'action=pricing' \
  https://za.proactiveisp.com/api/
