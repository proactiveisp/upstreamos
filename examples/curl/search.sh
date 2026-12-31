#!/usr/bin/env bash
set -euo pipefail
curl --user "${UPSTREAMOS_USERNAME:?}:${UPSTREAMOS_PASSWORD:?}" \
  --data-urlencode 'endpoint=domains' \
  --data-urlencode 'action=search' \
  --data-urlencode 'testmode=false' \
  --data-urlencode 'domain=xiigroupp.co.za' \
  https://za.proactiveisp.com/api/
