#!/usr/bin/env bash
set -euo pipefail

: "${UPSTREAMOS_USERNAME:?Set UPSTREAMOS_USERNAME}"
: "${UPSTREAMOS_PASSWORD:?Set UPSTREAMOS_PASSWORD}"

curl --fail-with-body --silent --show-error \
  --user "$UPSTREAMOS_USERNAME:$UPSTREAMOS_PASSWORD" \
  --data-urlencode 'endpoint=hosting' \
  --data-urlencode 'action=create' \
  --data-urlencode 'domain=yvvtttbetguys.co.za' \
  --data-urlencode 'name=basic' \
  --data-urlencode 'type=shared' \
  --data-urlencode 'testmode=true' \
  --data-urlencode 'uid=1234567890' \
  'https://za.proactiveisp.com/api/'
