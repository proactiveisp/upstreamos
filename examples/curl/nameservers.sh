#!/usr/bin/env bash
set -euo pipefail
[[ "${ALLOW_MUTATION:-}" == yes ]] || { echo "Set ALLOW_MUTATION=yes only after verifying test mode"; exit 1; }
curl --user "${UPSTREAMOS_USERNAME:?}:${UPSTREAMOS_PASSWORD:?}" \
  --data-urlencode 'endpoint=domains' \
  --data-urlencode 'action=nameservers' \
  --data-urlencode 'domain=creditpay.co.za' \
  --data-urlencode 'ns1=ns1.cpns.host' \
  --data-urlencode 'ns2=ns2.cpns.zone' \
  --data-urlencode 'testmode=0' \
  https://za.proactiveisp.com/api/
