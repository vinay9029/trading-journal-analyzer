import pandas as pd
import json
import os

files = os.listdir("uploads")
file_path = "uploads/" + files[0]

data = pd.read_csv(file_path)

data["Profit"] = (data["Exit"] - data["Entry"]) * data["Lot"]

wins = len(data[data["Profit"] > 0])
loss = len(data[data["Profit"] < 0])
total = len(data)

win_rate = round((wins / total) * 100, 2)

equity_curve = data["Profit"].cumsum().tolist()
setup_profit = data.groupby("Setup")["Profit"].sum().to_dict()

pair_profit = data.groupby("Pair")["Profit"].sum().to_dict()

best_pair=max(pair_profit,key=pair_profit.get)
worst_pair=min(pair_profit,key=pair_profit.get)

#average
avg_pair=round(data["Profit"].mean(),5)


result = {
    "total_trades": total,
    "winning_trades": wins,
    "losing_trades": loss,
    "win_rate": win_rate,
    "pair_profit": pair_profit,
    "setup_profit": setup_profit,
    "equity_curve": equity_curve,
    "best_pair":best_pair,
    "worst_pair":worst_pair,
    "avg_pair":avg_pair
}
print(json.dumps(result, indent=4))
