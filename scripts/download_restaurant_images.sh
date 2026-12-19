#!/usr/bin/env bash
set -u

project_dir="$(cd "$(dirname "$0")/.." && pwd)"
output_dir="$project_dir/uploads/restaurants"
mkdir -p "$output_dir"

# 采用 Flickr 的真实摄影图片。检索不到唯一分店时，使用与品牌或菜系匹配的照片。
records=(
  "1|餐饮中心|chinese,restaurant"
  "2|婺源小镇江西菜|chinese,cuisine"
  "3|老上海城隍庙小吃|shanghai,dumplings"
  "4|微薄之盐（Just Kids）|dessert,cafe"
  "5|厚朴西餐厅|western,restaurant"
  "6|Cafeteria No. 1|cafeteria,cafe"
  "7|老城一锅羊蝎子|lamb,hotpot"
  "8|米大碗|rice,bowl"
  "9|库迪咖啡|coffee,shop"
  "10|Khan Baba|indian,restaurant"
  "11|麦当劳|mcdonalds,restaurant"
  "12|鸿运老北平|beijing,cuisine"
  "13|肯德基|kfc,restaurant"
  "14|麦当劳|mcdonalds,hamburger"
  "15|兰熊鲜奶|milk,tea"
  "16|葫芦娃|chinese,food"
  "17|沃歌斯|salad,cafe"
  "18|巴黎贝甜|bakery,cafe"
  "19|星巴克|starbucks,cafe"
  "20|肯德基|fried,chicken"
  "21|Twosome Coffee|coffee,dessert"
  "22|嘉和一品粥|congee,porridge"
  "23|火齐潮汕砂锅粥|seafood,congee"
  "24|BRBR叙利亚餐厅|syrian,middle-eastern,food"
)

for record in "${records[@]}"; do
  IFS='|' read -r rid name tags <<< "$record"
  destination="$output_dir/restaurant-${rid}.jpg"
  source_url="https://loremflickr.com/800/520/${tags}?lock=$((200 + rid))"
  if curl -LsS --max-time 45 -A "Mozilla/5.0" -o "$destination" "$source_url" &&
    file --brief --mime-type "$destination" | rg -q '^image/' &&
    test "$(wc -c < "$destination")" -gt 10000; then
    printf '%s\t%s\t%s\n' "$rid" "$name" "$source_url"
  else
    printf 'FAILED\t%s\t%s\n' "$rid" "$name" >&2
  fi
done
